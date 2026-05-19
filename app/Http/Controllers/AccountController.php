<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $user = Auth::user();
        if (! $user instanceof User) {
            return redirect()->route('home');
        }
        if (! $user->isCustomer()) {
            return redirect()->route(match ($user->role) {
                'director' => 'director.dashboard',
                'content_manager' => 'products.index',
                'manager' => 'manager.orders',
                default => 'home',
            });
        }

        $orders = $user->orders()->orderByDesc('created_at')->paginate(5)->withQueryString();
        $contactMessages = $user->contactMessages()->orderByDesc('created_at')->get();

        $materialIds = collect($orders->items())
            ->flatMap(fn (Order $order) => collect($order->items ?? [])->pluck('id'))
            ->map(fn ($id) => (int) $id)
            ->filter(fn (int $id) => $id > 0)
            ->unique()
            ->values()
            ->all();

        $materialsById = Material::query()
            ->whereIn('id', $materialIds)
            ->get()
            ->keyBy('id');

        return view('account.index', compact('orders', 'contactMessages', 'materialsById'));
    }

    public function reorder(Request $request, Order $order): RedirectResponse
    {
        $user = Auth::user();
        abort_unless($user instanceof User && $user->isCustomer(), 403);
        abort_unless((int) $order->user_id === (int) $user->id, 403);

        $cart = session('cart', []);
        $added = 0;
        $skipped = [];
        $partial = [];

        foreach ($order->items ?? [] as $line) {
            $materialId = (int) ($line['id'] ?? 0);
            if ($materialId < 1) {
                continue;
            }

            $material = Material::query()->find($materialId);
            if ($material === null) {
                $skipped[] = (string) ($line['name'] ?? 'Товар');

                continue;
            }

            $material->refresh();
            $requestedQty = max(1, (int) ($line['qty'] ?? 1));
            $inCart = (int) ($cart[$materialId]['qty'] ?? 0);
            $max = $material->maxPurchasableQty();

            if ($max !== null && $max < 1) {
                $skipped[] = $material->product_name;

                continue;
            }

            $qtyToAdd = $requestedQty;
            if ($max !== null) {
                $canAdd = max(0, $max - $inCart);
                if ($canAdd < 1) {
                    $skipped[] = $material->product_name;

                    continue;
                }
                $qtyToAdd = min($requestedQty, $canAdd);
            } else {
                $qtyToAdd = min($requestedQty, max(0, 9999 - $inCart));
                if ($qtyToAdd < 1) {
                    $skipped[] = $material->product_name;

                    continue;
                }
            }

            if ($qtyToAdd < 1) {
                continue;
            }

            if (isset($cart[$materialId])) {
                $newQty = $inCart + $qtyToAdd;
                if ($max !== null) {
                    $newQty = min($newQty, $max);
                } else {
                    $newQty = min($newQty, 9999);
                }
                $qtyToAdd = $newQty - $inCart;
                if ($qtyToAdd < 1) {
                    $skipped[] = $material->product_name;

                    continue;
                }
                $cart[$materialId]['qty'] = $newQty;
                $cart[$materialId]['name'] = $material->product_name;
                $cart[$materialId]['price'] = (float) $material->price;
                $cart[$materialId]['image_path'] = $material->image_path;
            } else {
                $newQty = $qtyToAdd;
                if ($max !== null) {
                    $newQty = min($newQty, $max);
                }
                if ($newQty < 1) {
                    $skipped[] = $material->product_name;

                    continue;
                }
                $qtyToAdd = $newQty;
                $cart[$materialId] = [
                    'id' => $material->id,
                    'name' => $material->product_name,
                    'price' => (float) $material->price,
                    'qty' => $newQty,
                    'image_path' => $material->image_path,
                ];
            }

            $added++;
            if ($max !== null && $requestedQty > $qtyToAdd) {
                $partial[] = $material->product_name.' (добавлено '.$qtyToAdd.' из '.$requestedQty.')';
            }
        }

        session(['cart' => $cart]);

        if ($added === 0) {
            return redirect()
                ->route('account.index')
                ->withErrors(['reorder' => 'Не удалось добавить товары: их нет на складе или они сняты с продажи.']);
        }

        $message = 'Товары из заказа добавлены в корзину.';
        if ($partial !== []) {
            $message .= ' Недостаточно на складе: '.implode('; ', array_unique($partial)).'.';
        }
        if ($skipped !== []) {
            $message .= ' Не добавлены: '.implode(', ', array_unique($skipped)).'.';
        }

        return redirect()->route('cart.index')->with('success', $message);
    }
}

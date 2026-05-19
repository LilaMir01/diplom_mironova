<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CartController extends Controller
{
    public function index()
    {
        $cart = $this->cartWithStockLimits(session('cart', []));
        $total = collect($cart)->sum(fn ($item) => $item['qty'] * $item['price']);

        return view('cart.index', compact('cart', 'total'));
    }

    public function add(Request $request, Material $material)
    {
        $data = $request->validate([
            'qty' => 'required|integer|min:1|max:9999',
        ]);
        $qty = (int) $data['qty'];
        $cart = session('cart', []);
        $material->refresh();
        $inCart = (int) ($cart[$material->id]['qty'] ?? 0);
        $max = $material->maxPurchasableQty();
        if ($max !== null && $inCart + $qty > $max) {
            return back()->withErrors([
                'qty' => 'На складе доступно не более '.$max.' шт. (в корзине уже '.$inCart.' шт.).',
            ])->withInput();
        }

        if (isset($cart[$material->id])) {
            $cart[$material->id]['qty'] = min(9999, $cart[$material->id]['qty'] + $qty);
        } else {
            $cart[$material->id] = [
                'id' => $material->id,
                'name' => $material->product_name,
                'price' => (float) $material->price,
                'qty' => $qty,
                'image_path' => $material->image_path,
            ];
        }

        session(['cart' => $cart]);

        return back()->with('success', 'Товар добавлен в корзину.');
    }

    public function buyNow(Request $request, Material $material)
    {
        $data = $request->validate([
            'qty' => 'required|integer|min:1|max:9999',
        ]);
        $qty = (int) $data['qty'];
        $cart = session('cart', []);
        $material->refresh();
        $inCart = (int) ($cart[$material->id]['qty'] ?? 0);
        $max = $material->maxPurchasableQty();
        if ($max !== null && $inCart + $qty > $max) {
            return back()->withErrors([
                'qty' => 'На складе доступно не более '.$max.' шт. (в корзине уже '.$inCart.' шт.).',
            ])->withInput();
        }

        if (isset($cart[$material->id])) {
            $cart[$material->id]['qty'] = min(9999, $cart[$material->id]['qty'] + $qty);
        } else {
            $cart[$material->id] = [
                'id' => $material->id,
                'name' => $material->product_name,
                'price' => (float) $material->price,
                'qty' => $qty,
                'image_path' => $material->image_path,
            ];
        }

        session(['cart' => $cart]);

        return redirect()
            ->route('cart.index', ['checkout' => 1])
            ->with('success', 'Товар добавлен. Заполните данные ниже, чтобы оформить заказ.');
    }

    public function update(Request $request, Material $material)
    {
        $data = $request->validate([
            'qty' => 'required|integer|min:1|max:9999',
        ]);
        $material->refresh();
        $max = $material->maxPurchasableQty();
        if ($max !== null && (int) $data['qty'] > $max) {
            return back()->withErrors([
                'qty' => 'На складе доступно не более '.$max.' шт.',
            ])->withInput();
        }

        $cart = session('cart', []);
        if (isset($cart[$material->id])) {
            $cart[$material->id]['qty'] = (int) $data['qty'];
            session(['cart' => $cart]);
        }

        $cart = session('cart', []);
        $grandTotal = (float) collect($cart)->sum(fn ($item) => $item['qty'] * $item['price']);
        $line = $cart[$material->id] ?? null;
        $lineTotal = $line !== null ? (float) ($line['qty'] * $line['price']) : 0.0;

        if ($request->expectsJson()) {
            return response()->json([
                'lineTotal' => $lineTotal,
                'grandTotal' => $grandTotal,
                'qty' => $line !== null ? (int) $line['qty'] : (int) $data['qty'],
            ]);
        }

        return back()->with('success', 'Количество обновлено.');
    }

    public function remove(Material $material)
    {
        $cart = session('cart', []);
        unset($cart[$material->id]);
        session(['cart' => $cart]);

        return back()->with('success', 'Товар удалён из корзины.');
    }

    public function checkout(Request $request)
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return back()->withErrors(['cart' => 'Корзина пуста.']);
        }

        $data = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'payment_method' => 'required|in:cash,card',
        ]);

        $phoneDigits = preg_replace('/\D/', '', $data['customer_phone']);
        if (! preg_match('/^7\d{10}$/', $phoneDigits)) {
            return back()->withErrors([
                'customer_phone' => 'Укажите номер в формате +7 xxx xxx-xx-xx.',
            ])->withInput();
        }
        $data['customer_phone'] = '+7 '.substr($phoneDigits, 1, 3).' '.substr($phoneDigits, 4, 3).'-'.substr($phoneDigits, 7, 2).'-'.substr($phoneDigits, 9, 2);

        if ($data['payment_method'] === 'card') {
            session([
                'pending_checkout' => [
                    'customer_name' => $data['customer_name'],
                    'customer_phone' => $data['customer_phone'],
                    'payment_method' => 'card',
                ],
            ]);

            return redirect()->route('cart.payment');
        }

        return $this->finalizeCheckout($data['customer_name'], $data['customer_phone'], 'cash');
    }

    public function payment()
    {
        if (empty(session('cart', [])) || empty(session('pending_checkout'))) {
            return redirect()->route('cart.index')->withErrors(['cart' => 'Нет данных для оплаты. Оформите заказ заново.']);
        }

        $total = collect(session('cart', []))->sum(fn ($item) => $item['qty'] * $item['price']);

        return view('cart.payment', compact('total'));
    }

    public function completePayment(Request $request)
    {
        if (empty(session('cart', [])) || empty(session('pending_checkout'))) {
            return redirect()->route('cart.index')->withErrors(['cart' => 'Нет данных для оплаты. Оформите заказ заново.']);
        }

        $request->validate([
            'card_number' => 'required|string|max:30',
            'card_expiry' => 'required|string|max:7',
            'card_cvc' => 'required|string|max:4',
        ]);

        $pending = session('pending_checkout');

        return $this->finalizeCheckout(
            $pending['customer_name'],
            $pending['customer_phone'],
            'card',
            'Оплата прошла успешно'
        );
    }

    private function finalizeCheckout(string $customerName, string $customerPhone, string $paymentMethod, ?string $successMessage = null)
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->withErrors(['cart' => 'Корзина пуста.']);
        }

        $total = collect($cart)->sum(fn ($item) => $item['qty'] * $item['price']);

        try {
            DB::transaction(function () use ($cart, $customerName, $customerPhone, $paymentMethod, $total) {
                foreach ($cart as $id => $item) {
                    $material = Material::query()->lockForUpdate()->find((int) $id);
                    if ($material === null) {
                        continue;
                    }
                    $qty = (int) $item['qty'];
                    if (! $material->hasFiniteStock()) {
                        continue;
                    }
                    $avail = (int) $material->stock_qty;
                    if ($qty > $avail) {
                        throw ValidationException::withMessages([
                            'cart' => 'Товар «'.$material->product_name.'»: на складе '.$avail.' шт., в заказе '.$qty.' шт. Уменьшите количество.',
                        ]);
                    }
                    $new = $avail - $qty;
                    if ($new <= 0) {
                        $material->update([
                            'stock_qty' => null,
                            'stock_mode' => 'on_order',
                            'stock_text' => null,
                        ]);
                    } else {
                        $material->update(['stock_qty' => $new]);
                    }
                }

                Order::create([
                    'user_id' => Auth::id(),
                    'customer_name' => $customerName,
                    'customer_phone' => $customerPhone,
                    'status' => 'new',
                    'total' => $total,
                    'items' => array_values($cart),
                ]);
            });
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }

        session()->forget(['cart', 'pending_checkout']);

        return redirect()->route('cart.index')->with('success', $successMessage ?? 'Заказ успешно оформлен.');
    }

    /**
     * @param  array<int, array<string, mixed>>  $cart
     * @return array<int, array<string, mixed>>
     */
    private function cartWithStockLimits(array $cart): array
    {
        foreach ($cart as $id => &$item) {
            $material = Material::query()->find((int) $id);
            $max = $material?->maxPurchasableQty();
            $item['max_qty'] = $max ?? 9999;
            $item['availability'] = $material?->availabilityLineForCatalog() ?? '—';
            $item['on_order'] = $material !== null && $material->isOnOrder();
        }
        unset($item);

        return $cart;
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Order;
use App\Support\OrderStatus;
use Illuminate\Http\Request;

class ManagerController extends Controller
{
    public function orders(Request $request)
    {
        $query = Order::query()->orderByDesc('created_at');

        if ($request->filled('search')) {
            $term = '%'.$request->string('search').'%';
            $query->where(function ($q) use ($term) {
                $q->where('customer_name', 'like', $term)
                    ->orWhere('customer_phone', 'like', $term);
            });
        }

        $orders = $query->paginate(10)->withQueryString();
        $statusLabels = OrderStatus::labels();

        return view('manager.orders', compact('orders', 'statusLabels'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => 'required|in:new,processing,done',
        ]);

        $order->update($data);

        return back()->with('success', 'Статус заказа обновлён.');
    }

    public function feedback()
    {
        $messages = ContactMessage::orderByDesc('created_at')->get();

        return view('manager.feedback', compact('messages'));
    }

    public function replyToContact(Request $request, ContactMessage $contactMessage)
    {
        $data = $request->validate([
            'manager_reply' => 'required|string|max:10000',
        ]);

        $contactMessage->update([
            'manager_reply' => $data['manager_reply'],
            'manager_replied_at' => now(),
        ]);

        return back()->with('success', 'Ответ отправлен клиенту.');
    }
}

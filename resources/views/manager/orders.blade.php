@extends('layouts.app')

@section('title', 'Кабинет менеджера — Альта Дизайн')

@section('content')
<section class="analytics-page manager-orders-page">
    <h1 class="cabinet-main-title">Личный кабинет менеджера</h1>
    @include('partials.flash-success', ['extraClass' => 'site-flash-success--mt'])

    <div class="manager-orders-toolbar">
        @include('partials.manager-client-search')
        <a class="btn-add manager-orders-toolbar__feedback" href="{{ route('manager.feedback') }}">Обратная связь</a>
    </div>

    <div class="manager-orders-table-wrap">
        <table class="data-table manager-orders-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Клиент</th>
                    <th>Телефон</th>
                    <th>Сумма</th>
                    <th>Статус</th>
                    <th>Действие</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>{{ $order->id }}</td>
                        <td>{{ $order->customer_name }}</td>
                        <td>{{ $order->customer_phone }}</td>
                        <td>{{ number_format((float) $order->total, 0, '.', ',') }} ₽</td>
                        <td>{{ $statusLabels[$order->status] ?? $order->status }}</td>
                        <td class="manager-orders-table__actions">
                            <form method="POST" action="{{ route('manager.orders.update', $order) }}" class="manager-order-status-form">
                                @csrf
                                @method('PUT')
                                <select name="status" class="manager-order-status-form__select">
                                    @foreach($statusLabels as $value => $label)
                                        <option value="{{ $value }}" {{ $order->status === $value ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <button class="btn-add manager-order-status-form__submit" type="submit">Сохранить</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">Заказов пока нет.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($orders->hasPages())
        <div class="products-pagination manager-orders-pagination">
            {{ $orders->withQueryString()->links('pagination::default') }}
        </div>
    @endif
</section>
@endsection

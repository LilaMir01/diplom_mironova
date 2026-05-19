@extends('layouts.app')

@section('title', 'Оплата картой — Альта Дизайн')

@section('content')
<section class="catalog-page cart-payment-page" data-cart-payment-page>
    <h1>Оплата заказа</h1>
    <p class="cart-payment-page__amount">К оплате: <strong>{{ number_format((float) $total, 0, '.', ',') }} ₽</strong></p>

    <form method="POST" action="{{ route('cart.payment.complete') }}" class="card-payment-form">
        @csrf

        <div class="card-payment-visual">
            <div class="card-payment-visual__front">
                <div class="card-payment-visual__logos" aria-hidden="true">
                    <span>MC</span><span>VISA</span><span>МИР</span>
                </div>
                <label class="card-payment-field card-payment-field--number">
                    <span class="visually-hidden">Номер карты</span>
                    <input
                        type="text"
                        name="card_number"
                        class="js-card-number"
                        placeholder="Номер карты"
                        inputmode="numeric"
                        autocomplete="cc-number"
                        required
                    >
                </label>
                <label class="card-payment-field card-payment-field--expiry">
                    <span class="visually-hidden">Срок действия</span>
                    <input
                        type="text"
                        name="card_expiry"
                        class="js-card-expiry"
                        placeholder="00 / 00"
                        inputmode="numeric"
                        autocomplete="cc-exp"
                        required
                    >
                </label>
            </div>
            <div class="card-payment-visual__back">
                <div class="card-payment-visual__stripe" aria-hidden="true"></div>
                <label class="card-payment-field card-payment-field--cvc">
                    <span class="visually-hidden">CVC</span>
                    <input
                        type="text"
                        name="card_cvc"
                        class="js-card-cvc"
                        placeholder="CVC"
                        inputmode="numeric"
                        autocomplete="cc-csc"
                        required
                    >
                </label>
                <p class="card-payment-visual__hint">Три цифры на обороте карты</p>
            </div>
        </div>

        <button type="submit" class="btn-add card-payment-form__submit">Оплатить</button>
    </form>

    <p class="cart-payment-page__back">
        <a href="{{ route('cart.index') }}" class="btn-add">← Вернуться в корзину</a>
    </p>
</section>
@endsection

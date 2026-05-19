@extends('layouts.app')

@section('title', 'Корзина — Альта Дизайн')
@section('meta_description', 'Корзина интернет-магазина Альта Дизайн: проверка товаров, изменение количества и оформление заказа фасадных материалов онлайн.')
@section('meta_keywords', 'корзина, оформить заказ, фасадные материалы, купить онлайн, Альта Дизайн')

@section('content')
<section class="catalog-page cart-page" data-cart-page>
    <h1>Корзина</h1>

    @include('partials.flash-success', ['extraClass' => 'site-flash-success--mb'])

    @if($errors->any())
        <ul class="auth-errors">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    @if(count($cart) > 0)
        <div class="cart-layout">
            <div class="cart-items">
                @foreach($cart as $item)
                    @php
                        $cartSrc = \App\Support\PublicAsset::url($item['image_path'] ?? '');
                        $maxQty = (int) ($item['max_qty'] ?? 9999);
                    @endphp
                    <article
                        class="cart-item-card"
                        data-cart-row
                        data-unit-price="{{ (float) $item['price'] }}"
                        data-max-qty="{{ $maxQty }}"
                    >
                        <div class="cart-item-card__main">
                            <div class="cart-item-card__image">
                                <img src="{{ $cartSrc ?? 'https://via.placeholder.com/80x60?text=Material' }}" alt="{{ $item['name'] }}">
                            </div>
                            <div class="cart-item-card__info">
                                <div class="cart-item-card__title-row">
                                    <p class="cart-item-card__name">{{ $item['name'] }}</p>
                                    <p class="cart-item-card__price">{{ number_format((float) $item['price'], 0, '.', ',') }} ₽</p>
                                </div>
                                @include('partials.product-availability', [
                                    'availabilityLine' => $item['availability'] ?? '—',
                                    'onOrder' => (bool) ($item['on_order'] ?? false),
                                    'extraClass' => 'cart-item-card__stock',
                                ])
                            </div>
                            <div class="cart-item-card__controls">
                                <div class="cart-item-card__qty-stack">
                                <form method="POST" action="{{ route('cart.update', $item['id']) }}" class="js-cart-qty-form">
                                    @csrf
                                    <div class="cart-qty-stepper">
                                        <button type="button" class="cart-qty-stepper__btn js-cart-qty-minus" aria-label="Уменьшить количество">−</button>
                                        <input
                                            type="text"
                                            name="qty"
                                            value="{{ $item['qty'] }}"
                                            class="cart-qty-stepper__input js-qty-restricted js-cart-qty-input"
                                            inputmode="numeric"
                                            autocomplete="off"
                                            aria-label="Количество"
                                            data-max-qty="{{ $maxQty }}"
                                        >
                                        <button type="button" class="cart-qty-stepper__btn js-cart-qty-plus" aria-label="Увеличить количество">+</button>
                                    </div>
                                </form>
                                <form method="POST" action="{{ route('cart.remove', $item['id']) }}" class="cart-item-card__remove-form cart-item-card__remove-form--full">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="cart-item-card__remove-btn" aria-label="Удалить из корзины">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <polyline points="3 6 5 6 21 6"></polyline>
                                            <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path>
                                            <path d="M10 11v6"></path>
                                            <path d="M14 11v6"></path>
                                            <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"></path>
                                        </svg>
                                    </button>
                                </form>
                                </div>
                            </div>
                        </div>
                        <span class="cart-item-card__line-sum js-cart-line-sum visually-hidden" aria-hidden="true">{{ number_format((float) $item['price'] * (int) $item['qty'], 0, '.', ',') }} ₽</span>
                    </article>
                @endforeach
            </div>

            <aside id="catalog-checkout-anchor" class="cart-summary">
                <div class="cart-summary__total-row">
                    <span class="cart-summary__total-label">Итого</span>
                    <span class="cart-summary__total-value"><span class="js-cart-grand-total">{{ number_format((float) $total, 0, '.', ',') }}</span> ₽</span>
                </div>

                <form method="POST" action="{{ route('cart.checkout') }}" class="cart-summary__form">
                    @csrf
                    <div class="form-group">
                        <label for="checkout-customer-name">Ваше ФИО</label>
                        <input id="checkout-customer-name" type="text" name="customer_name" value="{{ old('customer_name', auth()->user()?->name ?? '') }}" required>
                    </div>
                    <div class="form-group">
                        <label for="checkout-customer-phone">Телефон</label>
                        <input
                            id="checkout-customer-phone"
                            type="tel"
                            name="customer_phone"
                            value="{{ old('customer_phone', '+7 ') }}"
                            required
                            class="js-checkout-phone"
                            inputmode="tel"
                            autocomplete="tel"
                            placeholder="+7 xxx xxx-xx-xx"
                        >
                    </div>
                    <fieldset class="cart-summary__payment">
                        <legend>Способ оплаты</legend>
                        <div class="cart-summary__payment-cash">
                            <label class="cart-summary__payment-option">
                                <input type="radio" name="payment_method" value="cash" {{ old('payment_method', 'cash') === 'cash' ? 'checked' : '' }} required>
                                <span>Наличными</span>
                            </label>
                            <p class="cart-summary__payment-address">
                                По адресу: г.&nbsp;Сергиев Посад, Ярославское шоссе, д.&nbsp;4В, строение&nbsp;2;<br>
                                г.&nbsp;Хотьково, Горбуновская улица,&nbsp;31
                            </p>
                        </div>
                        <label class="cart-summary__payment-option cart-summary__payment-option--card">
                            <input type="radio" name="payment_method" value="card" {{ old('payment_method') === 'card' ? 'checked' : '' }}>
                            <span>Оплата по карте</span>
                        </label>
                    </fieldset>
                    <button type="submit" class="btn-add cart-summary__submit">Оформить заказ</button>
                </form>
            </aside>
        </div>
    @else
        <p class="cart-empty-msg">Корзина пуста.</p>
    @endif
</section>
@endsection

@extends('layouts.app')

@section('title', 'Страница не найдена — Альта Дизайн')

@section('content')
<section class="error-page error-page--404">
    <div class="error-page__inner">
        <p class="error-page__code" aria-hidden="true">404</p>
        <h1 class="error-page__title">Страница не найдена</h1>
        <p class="error-page__text">Такой страницы нет или ссылка устарела. Проверьте адрес или вернитесь на главную.</p>
        <div class="error-page__actions">
            <a href="{{ route('home') }}" class="btn-add error-page__btn">На главную</a>
            <a href="{{ route('catalog.index') }}" class="btn-add btn-add--outline error-page__btn">Каталог</a>
        </div>
    </div>
</section>
@endsection

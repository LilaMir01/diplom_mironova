@extends('layouts.app')

@section('title', 'Продукция — Альта Дизайн')
@section('meta_description', 'Каталог продукции Альта Дизайн: фасадные материалы, напольные покрытия, террасная доска, водосточные системы, утеплитель и изоляция.')
@section('meta_keywords', 'каталог фасадных материалов, продукция Альта Дизайн, сайдинг ПВХ, панели ПВХ, террасная доска, водосточные системы')

@section('content')
<section class="catalog-page-simple">
    <h1 class="catalog-title-simple">Продукция</h1>

    <div class="catalog-grid-simple">
        @foreach($productCards as $card)
            <article class="catalog-card-simple">
                @if($card['image_url'])
                    <img src="{{ $card['image_url'] }}" alt="{{ $card['name'] }}" loading="lazy">
                @else
                    <img src="https://via.placeholder.com/400x260?text={{ urlencode($card['name']) }}" alt="{{ $card['name'] }}" loading="lazy">
                @endif
                <div class="catalog-card-simple__content">
                    <h3>{{ $card['name'] }}</h3>
                    <a href="{{ $card['url'] }}">Подробнее</a>
                </div>
            </article>
        @endforeach
    </div>

    @if($productCards->hasPages())
        <div class="products-pagination catalog-products-pagination">
            {{ $productCards->links('pagination::default') }}
        </div>
    @endif
</section>
@endsection

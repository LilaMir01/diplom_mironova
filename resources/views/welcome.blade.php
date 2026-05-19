@extends('layouts.app')

@section('title', 'Альта Дизайн — Фасадные материалы')
@section('meta_description', 'Альта Дизайн — интернет-магазин фасадных материалов. Сайдинг, фасадные панели, декоративный камень и другие решения для отделки дома.')
@section('meta_keywords', 'Альта Дизайн, фасадные материалы, сайдинг, фасадные панели, декоративный камень, купить материалы для фасада')

@section('content')
<section class="hero-banner">
    <div class="banner-left">
        <div class="banner-image-wrapper">
            <img src="{{ asset('images/vu-anh-ExOmPidaHvY-unsplash.jpg') }}" alt="Частный дом с фасадными материалами">
        </div>
        <div class="banner-left-content">
            <h1>Альта Дизайн</h1>
            <p class="company-desc">Профессиональные фасадные материалы для вашего дома. Качество, надёжность и современные решения для строительства и ремонта.</p>
            <a href="{{ route('catalog.index') }}" class="btn-learn-more">Перейти к покупкам</a>
        </div>
    </div>
</section>

@if(isset($homeSlides) && $homeSlides->isNotEmpty())
@php $homeSlideCount = $homeSlides->count(); @endphp
<section class="home-slider-section" aria-label="Галерея">
    <h2 class="home-slider-section__title">Особые предложения и акции</h2>
    <div class="home-slider" data-home-slider>
        <button type="button" class="home-slider__btn home-slider__btn--prev" data-home-slider-prev aria-label="Предыдущий слайд">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
        </button>
        <div class="home-slider__viewport">
            <div
                class="home-slider__track"
                data-home-slider-track
                data-slide-count="{{ $homeSlideCount }}"
                style="width: {{ $homeSlideCount * 100 }}%;"
            >
                @foreach($homeSlides as $slide)
                    @php
                        $src = \App\Support\PublicAsset::url($slide->image_path ?? '') ?? '';
                        $slideFlexPct = $homeSlideCount > 0 ? 100 / $homeSlideCount : 100;
                    @endphp
                    <div class="home-slider__slide" style="flex: 0 0 {{ $slideFlexPct }}%; max-width: {{ $slideFlexPct }}%;">
                        <img src="{{ $src }}" alt="{{ $slide->alt_text ?? 'Слайд '.$slide->slot }}" loading="lazy">
                    </div>
                @endforeach
            </div>
        </div>
        <button type="button" class="home-slider__btn home-slider__btn--next" data-home-slider-next aria-label="Следующий слайд">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
        </button>
    </div>
    <div class="home-slider__dots" data-home-slider-dots aria-hidden="true"></div>
</section>
@endif

@if(isset($popularMaterials) && $popularMaterials->isNotEmpty())
<section class="home-popular-section" aria-labelledby="home-popular-title">
    <div class="home-popular-section__inner">
        <h2 id="home-popular-title" class="home-popular-section__title">Самые популярные позиции</h2>
        <p class="home-popular-section__lead">Товары, которые чаще всего выбирают наши покупатели</p>
        <ol class="home-popular-grid">
            @foreach($popularMaterials as $row)
                @php
                    $material = $row['material'];
                    $soldQty = (int) $row['sold_qty'];
                    $sectionSlug = $material->materialType?->slug;
                    $catalogUrl = $sectionSlug
                        ? route('catalog.section', ['category' => 'facade', 'sectionSlug' => $sectionSlug])
                        : route('catalog.index');
                    $excerpt = \App\Support\PopularMaterials::excerpt($material->description);
                    $metaParts = array_filter([
                        $material->materialType?->name,
                        $material->manufacturer?->name,
                        $material->color,
                    ]);
                @endphp
                <li class="home-popular-card">
                    <article class="home-popular-card__inner">
                        <span class="home-popular-card__rank" aria-hidden="true">{{ $loop->iteration }}</span>
                        <a href="{{ $catalogUrl }}" class="home-popular-card__media">
                            @if($material->image_url)
                                <img src="{{ $material->image_url }}" alt="{{ $material->product_name }}" loading="lazy" width="320" height="240">
                            @else
                                <span class="home-popular-card__media-placeholder" aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                                </span>
                            @endif
                        </a>
                        <div class="home-popular-card__body">
                            <h3 class="home-popular-card__title">
                                <a href="{{ $catalogUrl }}">{{ $material->product_name }}</a>
                            </h3>
                            @if(count($metaParts) > 0)
                                <p class="home-popular-card__meta">{{ implode(' · ', $metaParts) }}</p>
                            @endif
                            @if($excerpt !== '')
                                <p class="home-popular-card__desc">{{ $excerpt }}</p>
                            @endif
                            <p class="home-popular-card__price">{{ number_format((float) $material->price, 0, '.', ' ') }} ₽</p>
                            @if($soldQty > 0)
                                <p class="home-popular-card__sold">Заказано: {{ number_format($soldQty, 0, '.', ' ') }} шт.</p>
                            @endif
                            <a href="{{ $catalogUrl }}" class="home-popular-card__link">Смотреть в каталоге</a>
                        </div>
                    </article>
                </li>
            @endforeach
        </ol>
    </div>
</section>
@endif

<section class="about-section" id="about">
    <div class="about-container">
        <h2>О нас</h2>
        <div class="about-content">
            <p>Компания «Альта Дизайн» — надёжный партнёр в сфере продажи фасадных материалов. Мы предлагаем широкий ассортимент продукции для облицовки зданий: сайдинг, фасадные панели, декоративный камень, штукатурные системы и многое другое.</p>
            <p>Наша информационная система помогает управлять заказами, каталогом и обратной связью с клиентами, а встроенный модуль аналитики позволяет отслеживать динамику продаж и принимать обоснованные бизнес-решения.</p>
        </div>
        <div class="offices-container">
            <div class="office-card">
                <img src="{{ asset('images/oneOne.png') }}" alt="Офис №1">
                <div class="office-caption">
                    <strong>Офис №1</strong>
                    <span>г. Сергиев Посад</span>
                </div>
            </div>
            <div class="office-card">
                <img src="{{ asset('images/twoTwo.png') }}" alt="Офис №2">
                <div class="office-caption">
                    <strong>Офис №2</strong>
                    <span>г. Хотьково</span>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

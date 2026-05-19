@extends('layouts.app')

@section('title', 'Товары — Альта Дизайн')

@section('content')
@php
    $dimensionUnits = ['mm' => 'мм', 'см' => 'см', 'м' => 'м', 'м²' => 'м²', 'м³' => 'м³'];
@endphp
<div class="stores-page products-page" data-products-creator>

    @include('partials.flash-success', ['extraClass' => 'site-flash-success--mb'])

    @if(auth()->user()?->isContentManager())
    <h1 class="cabinet-main-title">Кабинет контент-менеджера</h1>
    <section class="stores-block stores-block--creator-slider">
        <h2>Слайдер на главной странице</h2>
        <p class="home-slides-hint">
            Рекомендуемый размер изображения: 1496×460 px. Формат: JPG, PNG, WEBP.
        </p>
        <form method="POST" action="{{ route('products.home-slides.update') }}" enctype="multipart/form-data" class="form-inline form-inline--plain home-slides-form">
            @csrf
            @method('PUT')
            <div class="home-slides-form__grid">
                @foreach($homeSlides ?? [] as $slide)
                    <div class="home-slide-card">
                        <div class="home-slide-card__title">Слайд {{ $slide->slot }}</div>
                        <label class="creator-file creator-file--slide-only" for="home-slide-file-{{ $slide->slot }}">
                            <span class="creator-file__btn creator-file__btn--slide">Выбрать слайд</span>
                            <input id="home-slide-file-{{ $slide->slot }}" type="file" name="slide_file_{{ $slide->slot }}" accept="image/jpeg,image/png,image/webp,image/gif" class="creator-file__input js-creator-file-input js-home-slide-input">
                        </label>
                        <div class="home-slide-preview-wrap home-slide-preview-wrap--large">
                            <div class="home-slide-preview__empty home-slide-preview__empty--large js-home-slide-preview-empty" @if($slide->image_url) hidden @endif></div>
                            <img @if($slide->image_url) src="{{ $slide->image_url }}" @endif alt="" class="home-slide-preview__img home-slide-preview__img--large js-home-slide-preview-img" @if(empty($slide->image_url)) hidden @endif>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="home-slides-form__footer">
                <button type="submit" class="btn-add home-slides-form__save-btn">Сохранить слайдер</button>
            </div>
        </form>
    </section>
    <script type="application/json" id="creator-json-material-types">@json($materialTypes->map(fn ($t) => ['id' => $t->id, 'name' => $t->name]))</script>
    <script type="application/json" id="creator-json-manufacturers">@json($manufacturers->map(fn ($m) => ['id' => $m->id, 'name' => $m->name]))</script>

    @php
        $addMaterialTypeId = old('material_type_id');
        $addMaterialTypeName = $addMaterialTypeId ? ($materialTypes->firstWhere('id', $addMaterialTypeId)->name ?? '') : '';
        $addManufacturerId = old('manufacturer_id');
        $addManufacturerName = $addManufacturerId ? ($manufacturers->firstWhere('id', $addManufacturerId)->name ?? '') : '';
    @endphp
    <section class="stores-block stores-block--creator-product stores-block--creator-product-box">
        @include('partials.creator-add-product-form')
    </section>

    <section class="stores-block stores-block--creator-main">
        <section class="stores-block stores-block--creator-product-box creator-panel">
            <h2 class="creator-heading-center">Добавить материал и производителя</h2>
            <div class="creator-dual-forms creator-dual-forms--inline">
            <form method="POST" action="{{ route('products.material-types.store') }}" class="form-inline form-inline--plain creator-add-form creator-dual-forms__item creator-dual-forms__item--material">
                @csrf
                <div class="form-group">
                    <label>Название материала</label>
                    <input type="text" name="name" placeholder="Напр. Сайдинг" required>
                </div>
                <button type="submit" class="btn-add">Добавить материал</button>
            </form>
            <form method="POST" action="{{ route('products.manufacturers.store') }}" enctype="multipart/form-data" class="form-inline form-inline--plain creator-add-form creator-dual-forms__item creator-dual-forms__item--manufacturer">
            @csrf
            <div class="form-group">
                <label>Название производителя</label>
                <input type="text" name="name" placeholder="Напр. Альта Профиль" required>
            </div>
            <div class="form-group">
                <label>Логотип</label>
                <label class="creator-file">
                    <span class="creator-file__btn creator-file__btn--slide">Выбрать файл</span>
                    <span class="creator-file__name js-creator-file-name">Файл не выбран</span>
                    <input type="file" name="logo" accept="image/jpeg,image/png,image/webp,image/gif" class="creator-file__input js-creator-file-input">
                </label>
            </div>
            <button type="submit" class="btn-add">Добавить производителя</button>
            </form>
            </div>
        </section>

        <section class="stores-block stores-block--creator-product-box creator-panel creator-panel--catalog-page">
            <h2 class="creator-heading-center">Добавить раздел для нового материала</h2>
            <p class="home-slides-hint creator-heading-center">Новый раздел появится на странице «Продукция».</p>
            <form method="POST" action="{{ route('products.catalog-pages.store') }}" enctype="multipart/form-data" class="creator-catalog-page-form">
            @csrf
            <div class="creator-catalog-page-form__media">
                <div class="creator-catalog-page-preview js-catalog-page-preview" aria-hidden="true">
                    <svg class="creator-catalog-page-preview__icon js-catalog-page-preview-placeholder" xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                        <polyline points="21 15 16 10 5 21"></polyline>
                    </svg>
                    <img src="" alt="" class="creator-catalog-page-preview__img js-catalog-page-preview-img" hidden>
                </div>
                <label class="creator-file creator-file--catalog-page">
                    <span class="creator-file__btn creator-file__btn--slide">Выбрать файл</span>
                    <span class="creator-file__name js-creator-file-name">Файл не выбран</span>
                    <input type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif" class="creator-file__input js-creator-file-input js-catalog-page-file-input" required>
                </label>
            </div>
            <div class="creator-catalog-page-form__fields">
                <div class="form-group">
                    <label class="creator-catalog-page-form__title-label">Название материала (заголовок раздела)</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Напр. Новый фасад" class="creator-field-input" required>
                </div>
                <div class="creator-catalog-page-form__actions">
                    <button type="submit" class="btn-add">Добавить страницу</button>
                </div>
            </div>
        </form>
        </section>

        <section class="stores-block stores-block--creator-product-box creator-panel creator-panel--delete">
            <h2 class="creator-heading-center">Удалить материал или производителя</h2>
            <div class="creator-delete-grid">
            <div class="creator-delete-col">
                <h3 class="creator-delete-col__title">Выберите материал</h3>
                <div class="creator-combo" data-combo-role="material-type">
                    <input type="text" class="creator-combo__input" autocomplete="off" placeholder="Материал" aria-autocomplete="list" aria-expanded="false">
                    <ul class="creator-combo__list" hidden role="listbox"></ul>
                </div>
                <form method="POST" class="js-confirm-delete js-creator-delete-with-action creator-delete-form" data-entity-label="материал" data-url-base="{{ url('products/material-types') }}" data-selected-id="">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-creator-danger" disabled>Удалить</button>
                </form>
            </div>
            <div class="creator-delete-col">
                <h3 class="creator-delete-col__title">Выберите производителя</h3>
                <div class="creator-combo" data-combo-role="manufacturer">
                    <input type="text" class="creator-combo__input" autocomplete="off" placeholder="Производитель" aria-autocomplete="list" aria-expanded="false">
                    <ul class="creator-combo__list" hidden role="listbox"></ul>
                </div>
                <form method="POST" class="js-confirm-delete js-creator-delete-with-action creator-delete-form" data-entity-label="производителя" data-url-base="{{ url('products/manufacturers') }}" data-selected-id="">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-creator-danger" disabled>Удалить</button>
                </form>
            </div>
            </div>
        </section>

        <h2 class="creator-section-spaced">Все товары</h2>
        <form method="GET" action="{{ route('products.index') }}" class="products-filter-bar form-inline form-inline--plain">
            @if(request()->has('edit'))
                <input type="hidden" name="edit" value="{{ request('edit') }}">
            @endif
            <div class="form-group">
                <label for="filter_material_type_id">Материал</label>
                <select name="filter_material_type_id" id="filter_material_type_id">
                    <option value="">Все</option>
                    @foreach($materialTypes as $t)
                        <option value="{{ $t->id }}" {{ (string) request('filter_material_type_id') === (string) $t->id ? 'selected' : '' }}>{{ $t->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="filter_manufacturer_id">Производитель</label>
                <select name="filter_manufacturer_id" id="filter_manufacturer_id">
                    <option value="">Все</option>
                    @foreach($manufacturers as $m)
                        <option value="{{ $m->id }}" {{ (string) request('filter_manufacturer_id') === (string) $m->id ? 'selected' : '' }}>{{ $m->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="filter_product_name">Название товара</label>
                <select name="filter_product_name" id="filter_product_name">
                    <option value="">Все</option>
                    @foreach($productNamesForFilter ?? [] as $pname)
                        <option value="{{ $pname }}" {{ request('filter_product_name') === $pname ? 'selected' : '' }}>{{ $pname }}</option>
                    @endforeach
                </select>
            </div>
            <div class="products-filter-bar__actions">
                <button type="submit" class="btn-add">Найти</button>
                <a href="{{ route('products.index', array_filter(['edit' => request('edit')])) }}" class="products-filter-reset">Сбросить</a>
            </div>
        </form>

        <table class="data-table catalogue-table products-catalogue-table">
            <thead>
                <tr>
                    @if(auth()->user()?->isContentManager())
                    <th>Фото</th>
                    @endif
                    <th>Материал</th>
                    <th>Производитель</th>
                    <th>Название</th>
                    <th>Цвет</th>
                    <th>Габариты</th>
                    <th>Цена (₽)</th>
                    @if(auth()->user()?->isContentManager())
                    <th>Действия</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($materials as $m)
                    <tr>
                        @if(auth()->user()?->isContentManager())
                        <td class="products-table__img-cell">
                            @if($m->image_url)
                                <img src="{{ $m->image_url }}" alt="" class="products-table__thumb" width="64" height="64" loading="lazy">
                            @else
                                <span class="products-table__no-img">—</span>
                            @endif
                        </td>
                        @endif
                        <td>{{ $m->materialType->name ?? '—' }}</td>
                        <td>{{ $m->manufacturer->name ?? '—' }}</td>
                        <td>{{ $m->product_name }}</td>
                        <td>{{ $m->color ?? '—' }}</td>
                        <td>{{ $m->dimensions_label ?? '—' }}</td>
                        <td>{{ number_format((float) $m->price, 0, '.', ',') }}</td>
                        @if(auth()->user()?->isContentManager())
                        <td class="actions">
                            <a href="{{ route('products.index', ['edit' => $m->id]) }}#creator-product-form" class="btn-small btn-edit">Изменить</a>
                            <form method="POST" action="{{ route('products.materials.destroy', $m) }}" style="display: inline;" class="js-confirm-delete" data-entity-label="товар">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-small btn-danger">Удалить</button>
                            </form>
                        </td>
                        @endif
                    </tr>
                @empty
                    <tr class="empty-row"><td colspan="{{ auth()->user()?->isContentManager() ? 8 : 6 }}">Нет товаров.</td></tr>
                @endforelse
            </tbody>
        </table>

        @if(auth()->user()?->isContentManager() && $materials->hasPages())
            <div class="products-pagination">
                {{ $materials->withQueryString()->links('pagination::default') }}
            </div>
        @endif

        <h2 class="creator-section-spaced">Все производители</h2>
        <div class="creator-table-search-wrap" data-creator-table-search-root>
            @include('partials.catalog-product-search')
            <table class="data-table catalogue-table products-catalogue-table" data-creator-table-search-table>
            <thead>
                <tr>
                    <th>Логотип</th>
                    <th>Название</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @forelse($manufacturers as $manufacturer)
                    <tr data-search-name="{{ $manufacturer->name }}">
                        <td class="products-table__img-cell">
                            @if($manufacturer->logo_url)
                                <img src="{{ $manufacturer->logo_url }}" alt="{{ $manufacturer->name }}" class="products-table__thumb" width="64" height="64" loading="lazy">
                            @else
                                <span class="products-table__no-img">—</span>
                            @endif
                        </td>
                        <td>
                            <form method="POST" action="{{ route('products.manufacturers.update', $manufacturer) }}" enctype="multipart/form-data" class="manufacturer-edit-form">
                                @csrf
                                @method('PUT')
                                <input type="text" name="name" value="{{ $manufacturer->name }}" required>
                                <label class="creator-file">
                                    <span class="creator-file__btn creator-file__btn--slide">Выбрать файл</span>
                                    <span class="creator-file__name js-creator-file-name">Файл не выбран</span>
                                    <input type="file" name="logo" accept="image/jpeg,image/png,image/webp,image/gif" class="creator-file__input js-creator-file-input">
                                </label>
                                <button type="submit" class="btn-small btn-edit">Сохранить</button>
                            </form>
                        </td>
                        <td class="actions">
                            <form method="POST" action="{{ route('products.manufacturers.destroy', $manufacturer) }}" style="display: inline;" class="js-confirm-delete" data-entity-label="производителя">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-small btn-danger">Удалить</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row"><td colspan="3">Нет производителей.</td></tr>
                @endforelse
            </tbody>
        </table>
        </div>

        <h2 class="creator-section-spaced">Разделы на странице «Продукция»</h2>
        <div class="creator-table-search-wrap" data-creator-table-search-root>
            @include('partials.catalog-product-search')
            <table class="data-table catalogue-table products-catalogue-table" data-creator-table-search-table>
            <thead>
                <tr>
                    <th>Фото</th>
                    <th>Название</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @forelse($catalogPages ?? [] as $page)
                    <tr data-search-name="{{ $page->name }}">
                        <td class="products-table__img-cell">
                            @if($page->image_url)
                                <img src="{{ $page->image_url }}" alt="{{ $page->name }}" class="products-table__thumb" width="64" height="64" loading="lazy">
                            @else
                                <span class="products-table__no-img">—</span>
                            @endif
                        </td>
                        <td>
                            <form method="POST" action="{{ route('products.catalog-pages.update', $page) }}" enctype="multipart/form-data" class="catalog-page-edit-form">
                                @csrf
                                @method('PUT')
                                <input type="text" name="name" value="{{ $page->name }}" class="creator-field-input" required>
                                <label class="creator-file">
                                    <span class="creator-file__btn creator-file__btn--slide">Выбрать файл</span>
                                    <span class="creator-file__name js-creator-file-name">Файл не выбран</span>
                                    <input type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif" class="creator-file__input js-creator-file-input">
                                </label>
                                <button type="submit" class="btn-small btn-edit">Сохранить</button>
                            </form>
                        </td>
                        <td class="actions">
                            <form method="POST" action="{{ route('products.catalog-pages.destroy', $page) }}" style="display: inline;" class="js-confirm-delete" data-entity-label="раздел">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-small btn-danger">Удалить</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row"><td colspan="3">Нет разделов.</td></tr>
                @endforelse
            </tbody>
        </table>
        </div>
    @endif
    </section>
</div>
@endsection

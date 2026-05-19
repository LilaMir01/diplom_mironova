        <div class="creator-product-section">
        <h2 id="creator-product-form" class="creator-product-section__title">Добавить товар</h2>
        @if(isset($editMaterial))
            @php
                $editTypeId = old('material_type_id', $editMaterial->material_type_id);
                $editTypeName = $materialTypes->firstWhere('id', $editTypeId)?->name ?? '';
                $editManufId = old('manufacturer_id', $editMaterial->manufacturer_id);
                $editManufName = $manufacturers->firstWhere('id', $editManufId)?->name ?? '';
            @endphp
            <div class="form-edit">
                <form method="POST" action="{{ route('products.materials.update', $editMaterial) }}" enctype="multipart/form-data" class="creator-add-product-form-inner form-inline form-inline--plain">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label>Материал</label>
                        <div class="creator-combo" data-add-combo="material">
                            <input type="text" class="creator-combo__input" value="{{ $editTypeName }}" autocomplete="off" placeholder="Материал" aria-autocomplete="list" aria-expanded="false">
                            <ul class="creator-combo__list" hidden role="listbox"></ul>
                        </div>
                        <input type="hidden" name="material_type_id" class="js-add-product-type-id" value="{{ $editTypeId }}">
                    </div>
                    <div class="form-group">
                        <label>Производитель</label>
                        <div class="creator-combo" data-add-combo="manufacturer">
                            <input type="text" class="creator-combo__input" value="{{ $editManufName }}" autocomplete="off" placeholder="Производитель" aria-autocomplete="list" aria-expanded="false">
                            <ul class="creator-combo__list" hidden role="listbox"></ul>
                        </div>
                        <input type="hidden" name="manufacturer_id" class="js-add-product-manufacturer-id" value="{{ $editManufId }}">
                    </div>
                    <div class="form-group">
                        <label>Название продукта</label>
                        <input type="text" name="product_name" value="{{ old('product_name', $editMaterial->product_name) }}" required>
                    </div>
                    <div class="form-group">
                        <label>Цвет</label>
                        <input type="text" name="color" value="{{ old('color', $editMaterial->color) }}">
                    </div>
                    <div class="form-group">
                        <label>Габариты</label>
                        <input type="text" name="dimensions" value="{{ old('dimensions', $editMaterial->dimensions) }}" placeholder="3 x 0,205 м">
                    </div>
                    <div class="form-group">
                        <label for="edit_dimensions_unit">Ед. измерения</label>
                        <div class="creator-combo">
                            <select id="edit_dimensions_unit" name="dimensions_unit" class="creator-combo__input creator-unit-select">
                                <option value="">—</option>
                                @foreach($dimensionUnits as $unitValue => $unitLabel)
                                    <option value="{{ $unitValue }}" {{ old('dimensions_unit', $editMaterial->dimensions_unit) === $unitValue ? 'selected' : '' }}>{{ $unitLabel }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Цена (₽)</label>
                        <input type="number" name="price" step="0.01" min="0" value="{{ old('price', $editMaterial->price) }}" required>
                    </div>
                    <div class="form-group form-group--full-row">
                        <label for="edit_material_description">Описание</label>
                        <textarea id="edit_material_description" name="description" class="creator-description-field" rows="6" placeholder="Текст для карточки товара (виден только в окне при нажатии на товар в каталоге)">{{ old('description', $editMaterial->description) }}</textarea>
                    </div>
                    @php
                        $editGalleryUrls = $editMaterial->gallery_urls;
                    @endphp
                    <div class="form-group form-group--full-row creator-stock-form-row js-stock-mode-block">
                        <label for="edit_stock_qty" class="creator-stock-form-row__label">Наличие</label>
                        <div class="creator-stock-form-row__main">
                            <div class="creator-stock-qty-wrap">
                                <input type="number" id="edit_stock_qty" name="stock_qty" class="creator-stock-qty-input-narrow js-stock-qty-input" min="1" max="9999999" step="1" inputmode="numeric" value="{{ old('stock_qty', $editMaterial->stock_qty) }}" @disabled((bool) old('on_order', $editMaterial->stock_mode === 'on_order'))>
                                <span class="creator-stock-suffix" aria-hidden="true">шт.</span>
                            </div>
                            <label class="creator-on-order-toggle">
                                <input type="checkbox" name="on_order" value="1" class="js-on-order-checkbox" @checked((bool) old('on_order', $editMaterial->stock_mode === 'on_order'))>
                                <span class="creator-on-order-toggle__text">Под заказ</span>
                            </label>
                        </div>
                    </div>
                    <div class="creator-add-product-actions">
                        <div class="form-group form-group--full-row creator-photo-strip">
                            <div class="creator-photo-strip__labels">
                                <span class="creator-photo-strip__label-main">Основное фото товара<span class="creator-required-mark">*</span></span>
                                <span class="creator-photo-strip__label-extra">Дополнительные фото</span>
                            </div>
                            <div class="creator-photo-strip__row">
                                <div class="creator-photo-strip__slot creator-photo-strip__slot--main js-product-photo-field">
                                    <label class="creator-file creator-file--compact">
                                        <span class="creator-file__btn creator-file__btn--slide">Выбрать файл</span>
                                        <span class="creator-file__name js-creator-file-name">{{ $editMaterial->image_path ? 'Заменить' : 'Файл не выбран' }}</span>
                                        <input type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif" class="creator-file__input js-creator-file-input js-product-photo-file">
                                    </label>
                                    <img @if($editMaterial->image_url) src="{{ $editMaterial->image_url }}" @endif alt="" class="creator-photo-strip__preview creator-product-preview__img js-product-photo-preview" @if(empty($editMaterial->image_url)) hidden @endif>
                                </div>
                                @foreach(range(1, 4) as $gi)
                                    @php $gPreview = $editGalleryUrls[$gi - 1] ?? null; @endphp
                                    <div class="creator-photo-strip__slot creator-photo-strip__slot--extra">
                                        <label class="creator-file creator-file--compact">
                                            <span class="creator-file__btn creator-file__btn--slide">Выбрать файл</span>
                                            <span class="creator-file__name js-creator-file-name creator-file__name--hidden">Файл</span>
                                            <input type="file" name="gallery_{{ $gi }}" accept="image/jpeg,image/png,image/webp,image/gif" class="creator-file__input js-creator-file-input">
                                        </label>
                                        <img alt="" class="creator-photo-strip__preview creator-photo-strip__preview--small js-gallery-slot-preview" @if($gPreview) src="{{ $gPreview }}" @else hidden @endif>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <button type="submit" class="btn-add">Сохранить</button>
                    </div>
                </form>
            </div>
        @else
            <form method="POST" action="{{ route('products.materials.store') }}" enctype="multipart/form-data" class="form-inline form-inline--plain creator-add-product-form">
                @csrf
                <div class="form-group">
                    <label>Материал</label>
                    <div class="creator-combo" data-add-combo="material">
                        <input type="text" class="creator-combo__input" value="{{ $addMaterialTypeName }}" autocomplete="off" placeholder="Материал" aria-autocomplete="list" aria-expanded="false">
                        <ul class="creator-combo__list" hidden role="listbox"></ul>
                    </div>
                    <input type="hidden" name="material_type_id" class="js-add-product-type-id" value="{{ $addMaterialTypeId }}">
                </div>
                <div class="form-group">
                    <label>Производитель</label>
                    <div class="creator-combo" data-add-combo="manufacturer">
                        <input type="text" class="creator-combo__input" value="{{ $addManufacturerName }}" autocomplete="off" placeholder="Производитель" aria-autocomplete="list" aria-expanded="false">
                        <ul class="creator-combo__list" hidden role="listbox"></ul>
                    </div>
                    <input type="hidden" name="manufacturer_id" class="js-add-product-manufacturer-id" value="{{ $addManufacturerId }}">
                </div>
                <div class="form-group">
                    <label>Название продукта</label>
                    <input type="text" name="product_name" value="{{ old('product_name') }}" placeholder="Аляска Ивори" required>
                </div>
                <div class="form-group">
                    <label>Цвет</label>
                    <input type="text" name="color" value="{{ old('color') }}">
                </div>
                <div class="form-group">
                    <label>Габариты</label>
                    <input type="text" name="dimensions" value="{{ old('dimensions') }}" placeholder="3 x 0,205 м">
                </div>
                <div class="form-group">
                    <label for="add_dimensions_unit">Ед. измерения</label>
                    <div class="creator-combo">
                        <select id="add_dimensions_unit" name="dimensions_unit" class="creator-combo__input creator-unit-select">
                            <option value="">—</option>
                            @foreach($dimensionUnits as $unitValue => $unitLabel)
                                <option value="{{ $unitValue }}" {{ old('dimensions_unit') === $unitValue ? 'selected' : '' }}>{{ $unitLabel }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Цена (₽)</label>
                    <input type="number" name="price" step="0.01" min="0" value="{{ old('price', '') }}" required>
                </div>
                <div class="form-group form-group--full-row">
                    <label for="add_material_description">Описание</label>
                    <textarea id="add_material_description" name="description" class="creator-description-field" rows="6" placeholder="Текст для карточки товара (виден только в окне при нажатии на товар в каталоге)">{{ old('description') }}</textarea>
                </div>
                <div class="form-group form-group--full-row creator-stock-form-row js-stock-mode-block">
                    <label for="add_stock_qty" class="creator-stock-form-row__label">Наличие</label>
                    <div class="creator-stock-form-row__main">
                        <div class="creator-stock-qty-wrap">
                            <input type="number" id="add_stock_qty" name="stock_qty" class="creator-stock-qty-input-narrow js-stock-qty-input" min="1" max="9999999" step="1" inputmode="numeric" value="{{ old('stock_qty') }}" @disabled((bool) old('on_order', false))>
                            <span class="creator-stock-suffix" aria-hidden="true">шт.</span>
                        </div>
                        <label class="creator-on-order-toggle">
                            <input type="checkbox" name="on_order" value="1" class="js-on-order-checkbox" @checked((bool) old('on_order', false))>
                            <span class="creator-on-order-toggle__text">Под заказ</span>
                        </label>
                    </div>
                </div>
                <div class="creator-add-product-actions">
                    <div class="form-group form-group--full-row creator-photo-strip">
                        <div class="creator-photo-strip__labels">
                            <span class="creator-photo-strip__label-main">Основное фото товара<span class="creator-required-mark">*</span></span>
                            <span class="creator-photo-strip__label-extra">Дополнительные фото</span>
                        </div>
                        <div class="creator-photo-strip__row">
                            <div class="creator-photo-strip__slot creator-photo-strip__slot--main js-product-photo-field">
                                <label class="creator-file creator-file--compact">
                                    <span class="creator-file__btn creator-file__btn--slide">Выбрать файл</span>
                                    <span class="creator-file__name js-creator-file-name">Файл не выбран</span>
                                    <input type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif" class="creator-file__input js-creator-file-input js-product-photo-file" required>
                                </label>
                                <img src="" alt="" class="creator-photo-strip__preview creator-product-preview__img js-product-photo-preview" hidden>
                            </div>
                            @foreach(range(1, 4) as $gi)
                                <div class="creator-photo-strip__slot creator-photo-strip__slot--extra">
                                    <label class="creator-file creator-file--compact">
                                        <span class="creator-file__btn creator-file__btn--slide">Выбрать файл</span>
                                        <span class="creator-file__name js-creator-file-name creator-file__name--hidden">Файл</span>
                                        <input type="file" name="gallery_{{ $gi }}" accept="image/jpeg,image/png,image/webp,image/gif" class="creator-file__input js-creator-file-input">
                                    </label>
                                    <img alt="" class="creator-photo-strip__preview creator-photo-strip__preview--small js-gallery-slot-preview" hidden>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <button type="submit" class="btn-add">Добавить товар</button>
                </div>
            </form>
        @endif
        </div>

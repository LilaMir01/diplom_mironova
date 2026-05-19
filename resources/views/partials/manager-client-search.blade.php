<form method="GET" action="{{ route('manager.orders') }}" class="manager-client-search" data-manager-client-search>
    <span class="manager-client-search__label">Поиск клиента</span>
    <div class="manager-client-search__field-wrap">
        <label class="catalog-product-search__field manager-client-search__field">
            <span class="sr-only">Поиск по имени или номеру телефона клиента</span>
            <span class="catalog-product-search__icon-wrap" aria-hidden="true">
                <svg class="catalog-product-search__icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="m21 21-4.35-4.35"/>
                </svg>
            </span>
            <input
                type="text"
                id="manager-orders-search"
                name="search"
                class="catalog-product-search__input js-manager-client-search-input"
                placeholder="номер или имя клиента"
                value="{{ request('search') }}"
                autocomplete="off"
                enterkeyhint="search"
            >
            <button
                type="button"
                class="catalog-product-search__clear js-manager-client-search-clear"
                aria-label="Очистить поле"
                @if(! request()->filled('search')) hidden @endif
            >
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
                    <path d="M18 6L6 18M6 6l12 12"/>
                </svg>
            </button>
        </label>
    </div>
</form>

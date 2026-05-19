import './bootstrap';

// Анимация появления при прокрутке
document.addEventListener('DOMContentLoaded', function() {
    const observerOptions = {
        threshold: 0.15,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-in');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    document.querySelectorAll('.about-section, .about-feature').forEach(el => {
        el.classList.add('animate-on-scroll');
        observer.observe(el);
    });

    initProductsCreatorPage();
    initAuthPasswordToggle();

    const deleteForms = document.querySelectorAll('.js-confirm-delete');
    if (deleteForms.length > 0) {
        const backdrop = document.createElement('div');
        backdrop.className = 'confirm-modal-backdrop';
        backdrop.innerHTML = `
            <div class="confirm-modal">
                <p id="confirmDeleteText">Вы точно хотите удалить?</p>
                <div class="confirm-modal-buttons">
                    <button type="button" class="btn-modal-confirm" id="confirmDeleteYes">Да</button>
                    <button type="button" class="btn-modal-cancel" id="confirmDeleteNo">Нет</button>
                </div>
            </div>
        `;
        document.body.appendChild(backdrop);

        const confirmText = document.getElementById('confirmDeleteText');
        const btnYes = document.getElementById('confirmDeleteYes');
        const btnNo = document.getElementById('confirmDeleteNo');
        let activeForm = null;

        deleteForms.forEach((form) => {
            form.addEventListener('submit', (event) => {
                event.preventDefault();
                activeForm = form;
                const entity = form.dataset.entityLabel || 'элемент';
                confirmText.textContent = `Вы точно хотите удалить ${entity}?`;
                backdrop.classList.add('open');
            });
        });

        btnNo?.addEventListener('click', () => {
            activeForm = null;
            backdrop.classList.remove('open');
        });

        btnYes?.addEventListener('click', () => {
            if (activeForm) {
                activeForm.submit();
            }
        });
    }

    initPriceRangeDual();
    initHomeSlider();
    initCatalogProductModal();
    initCatalogProductCardSearch();
    initCreatorTableSearch();
    initManagerClientSearch();
    initDirectorCredentialsConfirm();
    initDirectorStaffDeleteConfirm();

    if (window.location.hash === '#creator-product-form') {
        requestAnimationFrame(() => {
            document.getElementById('creator-product-form')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    }

    initQtyRestrictedInputs();
    initCheckoutPhoneField();
    initCartQtyAutoUpdate();
    initCartQtySteppers();
    initCardPaymentPage();
    initHeaderMobileNav();
    initCartCheckoutScroll();
    initStockModeFields();
    initAnalyticsVisitsChart();
});

function initHeaderMobileNav() {
    const header = document.querySelector('[data-site-header]');
    const burger = document.querySelector('[data-header-burger]');
    const drawer = document.querySelector('[data-header-drawer]');
    const backdrop = document.querySelector('[data-header-nav-backdrop]');
    if (!header || !burger || !drawer) {
        return;
    }

    const mq = window.matchMedia('(max-width: 1024px)');

    const setOpen = (open) => {
        header.classList.toggle('is-nav-open', open);
        burger.setAttribute('aria-expanded', open ? 'true' : 'false');
        burger.setAttribute('aria-label', open ? 'Закрыть меню' : 'Открыть меню');
        if (backdrop) {
            backdrop.hidden = !open;
            backdrop.setAttribute('aria-hidden', open ? 'false' : 'true');
        }
        document.body.classList.toggle('has-mobile-nav-open', open);
    };

    const close = () => setOpen(false);

    burger.addEventListener('click', () => {
        if (!mq.matches) {
            return;
        }
        setOpen(!header.classList.contains('is-nav-open'));
    });

    backdrop?.addEventListener('click', close);

    drawer.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            if (mq.matches) {
                close();
            }
        });
    });

    window.addEventListener('resize', () => {
        if (!mq.matches) {
            close();
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && header.classList.contains('is-nav-open')) {
            close();
            burger.focus();
        }
    });
}

/**
 * Предпросмотр локального файла в img: сначала blob URL, при ошибке загрузки — data URL.
 */
function previewImageFromFile(img, file) {
    if (!img || !file) {
        return;
    }
    if (img.dataset.blobUrl) {
        URL.revokeObjectURL(img.dataset.blobUrl);
        delete img.dataset.blobUrl;
    }
    const url = URL.createObjectURL(file);
    img.dataset.blobUrl = url;
    img.onload = () => {
        img.hidden = false;
        img.onerror = null;
    };
    img.onerror = () => {
        img.onerror = null;
        URL.revokeObjectURL(url);
        delete img.dataset.blobUrl;
        const reader = new FileReader();
        reader.onload = () => {
            img.src = reader.result;
            img.hidden = false;
        };
        reader.onerror = () => {
            img.hidden = true;
        };
        reader.readAsDataURL(file);
    };
    img.src = url;
}

function initProductsCreatorPage() {
    const root = document.querySelector('[data-products-creator]');
    if (!root) {
        return;
    }

    root.querySelectorAll('.js-creator-file-input').forEach((input) => {
        const wrap = input.closest('.creator-file');
        const nameEl = wrap?.querySelector('.js-creator-file-name');
        input.addEventListener('change', () => {
            const f = input.files?.[0];
            if (nameEl) {
                nameEl.textContent = f ? f.name : 'Файл не выбран';
            }
            const photoField = input.closest('.js-product-photo-field');
            const previewImg = photoField?.querySelector('.js-product-photo-preview');
            if (previewImg && f) {
                previewImageFromFile(previewImg, f);
            }
            const gallerySlot = input.closest('.creator-photo-strip__slot--extra');
            const galleryPreview = gallerySlot?.querySelector('.js-gallery-slot-preview');
            if (galleryPreview && f) {
                previewImageFromFile(galleryPreview, f);
            }
            const slideCard = input.closest('.home-slide-card');
            const slideImg = slideCard?.querySelector('.js-home-slide-preview-img');
            const slideEmpty = slideCard?.querySelector('.js-home-slide-preview-empty');
            if (input.classList.contains('js-home-slide-input') && slideImg && f) {
                previewImageFromFile(slideImg, f);
                if (slideEmpty) {
                    slideEmpty.hidden = true;
                }
            }
            const catalogForm = input.closest('.creator-catalog-page-form');
            const catalogPreviewImg = catalogForm?.querySelector('.js-catalog-page-preview-img');
            const catalogPlaceholder = catalogForm?.querySelector('.js-catalog-page-preview-placeholder');
            if (input.classList.contains('js-catalog-page-file-input') && catalogPreviewImg && f) {
                previewImageFromFile(catalogPreviewImg, f);
                catalogPreviewImg.hidden = false;
                if (catalogPlaceholder) {
                    catalogPlaceholder.hidden = true;
                }
            }
        });
    });

    const typesJson = document.getElementById('creator-json-material-types');
    const manufsJson = document.getElementById('creator-json-manufacturers');
    if (!typesJson || !manufsJson) {
        return;
    }

    let types = [];
    let manufs = [];
    try {
        types = JSON.parse(typesJson.textContent || '[]');
        manufs = JSON.parse(manufsJson.textContent || '[]');
    } catch {
        return;
    }

    root.querySelectorAll('.js-creator-delete-with-action').forEach((form) => {
        form.addEventListener('submit', (e) => {
            const id = form.dataset.selectedId;
            if (!id) {
                e.preventDefault();
                e.stopImmediatePropagation();
                return;
            }
            const base = (form.dataset.urlBase || '').replace(/\/$/, '');
            form.action = `${base}/${id}`;
        }, true);
    });

    setupCreatorCombo(root.querySelector('[data-combo-role="material-type"]'), types);
    setupCreatorCombo(root.querySelector('[data-combo-role="manufacturer"]'), manufs);

    root.querySelectorAll('[data-add-combo="material"]').forEach((combo) => {
        const hidden = combo.closest('.form-group')?.querySelector('.js-add-product-type-id');
        setupPickerCombo(combo, types, { hiddenInput: hidden });
    });
    root.querySelectorAll('[data-add-combo="manufacturer"]').forEach((combo) => {
        const hidden = combo.closest('.form-group')?.querySelector('.js-add-product-manufacturer-id');
        setupPickerCombo(combo, manufs, { hiddenInput: hidden });
    });

    root.querySelectorAll('.creator-add-product-form, .creator-add-product-form-inner').forEach((form) => {
        form.addEventListener('submit', (e) => {
            const tid = form.querySelector('.js-add-product-type-id')?.value;
            const mid = form.querySelector('.js-add-product-manufacturer-id')?.value;
            if (!tid || !mid) {
                e.preventDefault();
                alert('Выберите материал и производителя из выпадающего списка.');
            }
        });
    });
}

function setupCreatorCombo(comboEl, items) {
    if (!comboEl || !Array.isArray(items)) {
        return;
    }
    const col = comboEl.closest('.creator-delete-col');
    const form = col?.querySelector('.js-creator-delete-with-action');
    const btn = form?.querySelector('button[type="submit"]');
    if (!form || !btn) {
        return;
    }
    setupPickerCombo(comboEl, items, { deleteForm: form, deleteBtn: btn });
}

/**
 * @param {HTMLElement} comboEl
 * @param {Array<{id: string|number, name: string}>} items
 * @param {{ hiddenInput?: HTMLInputElement|null, deleteForm?: HTMLFormElement, deleteBtn?: HTMLButtonElement }} config
 */
function setupPickerCombo(comboEl, items, config) {
    const { hiddenInput, deleteForm, deleteBtn } = config || {};
    const input = comboEl.querySelector('.creator-combo__input');
    const list = comboEl.querySelector('.creator-combo__list');
    if (!input || !list) {
        return;
    }
    const useDelete = Boolean(deleteForm && deleteBtn);
    const useHidden = Boolean(hiddenInput);
    if (!useDelete && !useHidden) {
        return;
    }

    function escapeHtml(s) {
        return String(s)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function render(filter) {
        const q = (filter || '').trim().toLowerCase();
        const matched = !q
            ? items
            : items.filter((i) => String(i.name).toLowerCase().includes(q));
        list.innerHTML = matched
            .slice(0, 50)
            .map(
                (i) =>
                    `<li role="option" tabindex="-1" data-id="${escapeHtml(String(i.id))}">${escapeHtml(String(i.name))}</li>`
            )
            .join('');
        list.hidden = matched.length === 0;
        input.setAttribute('aria-expanded', matched.length === 0 ? 'false' : 'true');
    }

    function clearSelection() {
        if (hiddenInput) {
            hiddenInput.value = '';
        }
        if (deleteForm) {
            deleteForm.dataset.selectedId = '';
        }
        if (deleteBtn) {
            deleteBtn.disabled = true;
        }
    }

    input.addEventListener('input', () => {
        clearSelection();
        render(input.value);
    });

    input.addEventListener('focus', () => {
        render(input.value);
    });

    list.addEventListener('click', (e) => {
        const li = e.target.closest('li[data-id]');
        if (!li) {
            return;
        }
        const id = li.getAttribute('data-id');
        const label = li.textContent || '';
        input.value = label;
        if (hiddenInput) {
            hiddenInput.value = id || '';
        }
        if (deleteForm) {
            deleteForm.dataset.selectedId = id || '';
        }
        if (deleteBtn) {
            deleteBtn.disabled = !id;
        }
        list.hidden = true;
        input.setAttribute('aria-expanded', 'false');
    });

    document.addEventListener('click', (e) => {
        if (!comboEl.contains(e.target)) {
            list.hidden = true;
            input.setAttribute('aria-expanded', 'false');
        }
    });
}

function initHomeSlider() {
    const root = document.querySelector('[data-home-slider]');
    if (!root) {
        return;
    }

    const track = root.querySelector('[data-home-slider-track]');
    const slides = track ? track.querySelectorAll('.home-slider__slide') : [];
    const prevBtn = root.querySelector('[data-home-slider-prev]');
    const nextBtn = root.querySelector('[data-home-slider-next]');
    const dotsWrap = document.querySelector('[data-home-slider-dots]');

    if (!track || slides.length === 0) {
        return;
    }

    let n = parseInt(track.dataset.slideCount || String(slides.length), 10);
    if (!Number.isFinite(n) || n < 1) {
        n = slides.length;
    }

    let index = 0;
    let autoplayTimer = null;

    function setTransform() {
        const pct = (100 / n) * index;
        track.style.transform = `translateX(-${pct}%)`;
    }

    function go(to) {
        index = (to + n) % n;
        setTransform();
        if (dotsWrap) {
            dotsWrap.querySelectorAll('.home-slider__dot').forEach((dot, di) => {
                dot.classList.toggle('is-active', di === index);
            });
        }
    }

    function restartAutoplay() {
        clearInterval(autoplayTimer);
        autoplayTimer = setInterval(() => {
            go(index + 1);
        }, 3000);
    }

    if (dotsWrap && n > 0) {
        dotsWrap.innerHTML = '';
        for (let k = 0; k < n; k += 1) {
            const b = document.createElement('button');
            b.type = 'button';
            b.className = `home-slider__dot${k === 0 ? ' is-active' : ''}`;
            b.setAttribute('aria-label', `Перейти к слайду ${k + 1}`);
            b.addEventListener('click', () => {
                go(k);
                restartAutoplay();
            });
            dotsWrap.appendChild(b);
        }
    }

    setTransform();
    restartAutoplay();

    prevBtn?.addEventListener('click', () => {
        go(index - 1);
        restartAutoplay();
    });
    nextBtn?.addEventListener('click', () => {
        go(index + 1);
        restartAutoplay();
    });
}

const CATALOG_PRODUCT_PLACEHOLDER_IMG = '/images/catalog/pol.png';

function initCartCheckoutScroll() {
    if (!document.querySelector('[data-cart-page]')) {
        return;
    }
    const params = new URLSearchParams(window.location.search);
    if (params.get('checkout') !== '1') {
        return;
    }
    requestAnimationFrame(() => {
        document.getElementById('catalog-checkout-anchor')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
}

function initStockModeFields() {
    document.querySelectorAll('.js-stock-mode-block').forEach((block) => {
        const qtyInput = block.querySelector('.js-stock-qty-input');
        const checkbox = block.querySelector('.js-on-order-checkbox');
        const sync = () => {
            const onOrder = !!checkbox?.checked;
            if (qtyInput) {
                qtyInput.disabled = onOrder;
                if (onOrder) {
                    qtyInput.value = '';
                }
            }
        };
        checkbox?.addEventListener('change', sync);
        qtyInput?.addEventListener('input', () => {
            const raw = String(qtyInput.value).replace(/\D/g, '');
            if (raw === '') {
                qtyInput.value = '';
                return;
            }
            const v = Math.min(9999999, Math.max(1, parseInt(raw, 10)));
            qtyInput.value = String(v);
        });
        qtyInput?.addEventListener('blur', () => {
            if (qtyInput.disabled) {
                return;
            }
            if (qtyInput.value === '') {
                qtyInput.value = '1';
            }
        });
        sync();
    });
}

function formatCheckoutPhoneValue(raw) {
    let digits = String(raw).replace(/\D/g, '');
    if (digits.startsWith('8')) {
        digits = '7' + digits.slice(1);
    }
    if (!digits.startsWith('7')) {
        digits = '7' + digits;
    }
    digits = digits.slice(0, 11);
    if (digits.length <= 1) {
        return '+7 ';
    }
    const local = digits.slice(1);
    let out = '+7 ';
    if (local.length > 0) {
        out += local.slice(0, 3);
    }
    if (local.length > 3) {
        out += ' ' + local.slice(3, 6);
    }
    if (local.length > 6) {
        out += '-' + local.slice(6, 8);
    }
    if (local.length > 8) {
        out += '-' + local.slice(8, 10);
    }
    return out;
}

function initCheckoutPhoneField() {
    document.querySelectorAll('.js-checkout-phone').forEach((input) => {
        if (!input.value.trim()) {
            input.value = '+7 ';
        } else {
            input.value = formatCheckoutPhoneValue(input.value);
        }

        input.addEventListener('focus', () => {
            if (!input.value.trim()) {
                input.value = '+7 ';
            }
        });

        input.addEventListener('keydown', (e) => {
            const allowedNav = ['Backspace', 'Delete', 'Tab', 'Escape', 'ArrowLeft', 'ArrowRight', 'Home', 'End'];
            if (allowedNav.includes(e.key)) {
                return;
            }
            if (e.ctrlKey || e.metaKey || e.altKey) {
                return;
            }
            if (e.key.length === 1 && !/[0-9]/.test(e.key)) {
                e.preventDefault();
            }
        });

        input.addEventListener('input', () => {
            input.value = formatCheckoutPhoneValue(input.value);
        });

        input.addEventListener('blur', () => {
            if (input.value.replace(/\D/g, '').length <= 1) {
                input.value = '+7 ';
            }
        });
    });
}

function getCartRowMaxQty(row, input) {
    const fromRow = parseInt(row?.dataset.maxQty, 10);
    if (Number.isFinite(fromRow) && fromRow > 0) {
        return fromRow;
    }
    const fromInput = parseInt(input?.dataset.maxQty, 10);
    if (Number.isFinite(fromInput) && fromInput > 0) {
        return fromInput;
    }
    return 9999;
}

function clampCartQtyValue(input, row) {
    const max = getCartRowMaxQty(row, input);
    let q = parseInt(String(input.value).replace(/\D/g, ''), 10);
    if (!Number.isFinite(q) || q < 1) {
        q = 1;
    }
    if (q > max) {
        q = max;
    }
    input.value = String(q);
    input.setAttribute('max', String(max));
    return q;
}

function initCartQtySteppers() {
    const root = document.querySelector('[data-cart-page]');
    if (!root) {
        return;
    }

    root.querySelectorAll('[data-cart-row]').forEach((row) => {
        const form = row.querySelector('.js-cart-qty-form');
        const input = form?.querySelector('input[name="qty"]');
        const minus = row.querySelector('.js-cart-qty-minus');
        const plus = row.querySelector('.js-cart-qty-plus');
        if (!form || !input) {
            return;
        }

        const max = getCartRowMaxQty(row, input);
        input.setAttribute('max', String(max));

        const syncPlusDisabled = () => {
            if (!plus) {
                return;
            }
            const q = clampCartQtyValue(input, row);
            const maxQ = getCartRowMaxQty(row, input);
            plus.disabled = q >= maxQ;
        };

        const applyQty = (next) => {
            input.value = String(next);
            clampCartQtyValue(input, row);
            syncPlusDisabled();
            recalcCartTotalsFromDom();
            syncCartQtyToServer(form).catch(() => {
                window.location.reload();
            });
        };

        minus?.addEventListener('click', () => {
            const q = clampCartQtyValue(input, row);
            if (q > 1) {
                applyQty(q - 1);
            }
        });

        plus?.addEventListener('click', () => {
            const q = clampCartQtyValue(input, row);
            const maxQ = getCartRowMaxQty(row, input);
            if (q < maxQ) {
                applyQty(q + 1);
            }
        });

        input.addEventListener('input', () => {
            clampCartQtyValue(input, row);
            syncPlusDisabled();
        });

        syncPlusDisabled();
    });
}

function formatCardNumberValue(raw) {
    const digits = String(raw).replace(/\D/g, '').slice(0, 16);
    const parts = [];
    if (digits.length > 0) {
        parts.push(digits.slice(0, 4));
    }
    if (digits.length > 4) {
        parts.push(digits.slice(4, 8));
    }
    if (digits.length > 8) {
        parts.push(digits.slice(8, 12));
    }
    if (digits.length > 12) {
        parts.push(digits.slice(12, 16));
    }
    return parts.join(' ');
}

function initAnalyticsVisitsChart() {
    const dataEl = document.getElementById('analytics-visits-data');
    const svg = document.querySelector('.js-analytics-visits-svg');
    if (!dataEl || !svg) {
        return;
    }

    let rows = [];
    try {
        rows = JSON.parse(dataEl.textContent || '[]');
    } catch {
        return;
    }
    if (!Array.isArray(rows) || rows.length < 1) {
        return;
    }

    const width = 900;
    const height = 280;
    const padL = 48;
    const padR = 16;
    const padT = 20;
    const padB = 40;
    const chartW = width - padL - padR;
    const chartH = height - padT - padB;

    const maxVal = Math.max(1, ...rows.map((r) => Number(r.visits ?? 0)));
    const step = maxVal <= 10 ? 2 : maxVal <= 50 ? 10 : 50;
    const yMax = Math.max(step, Math.ceil(maxVal / step) * step);

    const xAt = (index) => {
        if (rows.length === 1) {
            return padL + chartW / 2;
        }
        return padL + (index / (rows.length - 1)) * chartW;
    };
    const yAt = (value) => padT + chartH - (value / yMax) * chartH;

    const visitsPath = rows
        .map((row, i) => `${i === 0 ? 'M' : 'L'} ${xAt(i).toFixed(2)} ${yAt(Number(row.visits ?? 0)).toFixed(2)}`)
        .join(' ');

    const gridLines = [];
    for (let tick = 0; tick <= yMax; tick += step) {
        const y = yAt(tick).toFixed(2);
        gridLines.push(`<line x1="${padL}" y1="${y}" x2="${width - padR}" y2="${y}" class="analytics-visits-chart__grid"/>`);
        gridLines.push(`<text x="${padL - 8}" y="${y}" class="analytics-visits-chart__axis-y" text-anchor="end" dominant-baseline="middle">${tick}</text>`);
    }

    const xLabels = rows
        .map((row, i) => `<text x="${xAt(i).toFixed(2)}" y="${height - 6}" class="analytics-visits-chart__axis-x" text-anchor="middle">${row.label ?? ''}</text>`)
        .join('');

    svg.innerHTML = `
        ${gridLines.join('')}
        <path d="${visitsPath}" class="analytics-visits-chart__line analytics-visits-chart__line--total" fill="none"/>
        ${xLabels}
    `;
}

function formatCardExpiryValue(raw) {
    const digits = String(raw).replace(/\D/g, '').slice(0, 4);
    if (digits.length <= 2) {
        return digits;
    }
    return `${digits.slice(0, 2)} / ${digits.slice(2)}`;
}

function initCardPaymentPage() {
    const page = document.querySelector('[data-cart-payment-page]');
    if (!page) {
        return;
    }

    const cardNumber = page.querySelector('.js-card-number');
    const cardExpiry = page.querySelector('.js-card-expiry');
    const cardCvc = page.querySelector('.js-card-cvc');

    const digitsOnlyKeydown = (input) => {
        input?.addEventListener('keydown', (e) => {
            const allowedNav = ['Backspace', 'Delete', 'Tab', 'Escape', 'ArrowLeft', 'ArrowRight', 'Home', 'End'];
            if (allowedNav.includes(e.key) || e.ctrlKey || e.metaKey || e.altKey) {
                return;
            }
            if (e.key.length === 1 && !/[0-9]/.test(e.key)) {
                e.preventDefault();
            }
        });
    };

    digitsOnlyKeydown(cardNumber);
    digitsOnlyKeydown(cardExpiry);
    digitsOnlyKeydown(cardCvc);

    cardNumber?.addEventListener('input', () => {
        cardNumber.value = formatCardNumberValue(cardNumber.value);
    });

    cardExpiry?.addEventListener('input', () => {
        cardExpiry.value = formatCardExpiryValue(cardExpiry.value);
    });

    cardCvc?.addEventListener('input', () => {
        cardCvc.value = String(cardCvc.value).replace(/\D/g, '').slice(0, 3);
    });
}

function formatRubIntForCart(n) {
    return new Intl.NumberFormat('en-US', { maximumFractionDigits: 0 }).format(Math.round(Number(n)));
}

function recalcCartTotalsFromDom() {
    let grand = 0;
    document.querySelectorAll('[data-cart-row]').forEach((row) => {
        const input = row.querySelector('input[name="qty"]');
        let q = parseInt(input?.value, 10);
        if (!Number.isFinite(q) || input.value === '') {
            q = 1;
        }
        const unit = Number(row.dataset.unitPrice);
        const lineAmount = q * unit;
        grand += lineAmount;
        const sumEl = row.querySelector('.js-cart-line-sum');
        if (sumEl) {
            sumEl.textContent = formatRubIntForCart(lineAmount);
        }
    });
    const grandSpan = document.querySelector('.js-cart-grand-total');
    if (grandSpan) {
        grandSpan.textContent = formatRubIntForCart(grand);
    }
}

async function syncCartQtyToServer(form) {
    const input = form.querySelector('input[name="qty"]');
    if (!input) {
        return;
    }
    const row = form.closest('[data-cart-row]');
    let q = clampCartQtyValue(input, row);
    const token = form.querySelector('input[name="_token"]')?.value;
    if (!token) {
        return;
    }
    const fd = new FormData();
    fd.append('_token', token);
    fd.append('_method', 'PUT');
    fd.append('qty', String(q));
    const res = await fetch(form.action, {
        method: 'POST',
        headers: {
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
        },
        body: fd,
    });
    const data = await res.json().catch(() => ({}));
    if (!res.ok) {
        window.location.reload();
        return;
    }
    const sumEl = row?.querySelector('.js-cart-line-sum');
    if (sumEl && typeof data.lineTotal === 'number') {
        sumEl.textContent = formatRubIntForCart(data.lineTotal);
    }
    const grandSpan = document.querySelector('.js-cart-grand-total');
    if (grandSpan && typeof data.grandTotal === 'number') {
        grandSpan.textContent = formatRubIntForCart(data.grandTotal);
    }
}

function initCartQtyAutoUpdate() {
    const root = document.querySelector('[data-cart-page]');
    if (!root) {
        return;
    }

    const debounceTimers = new Map();

    root.querySelectorAll('.js-cart-qty-form').forEach((form) => {
        const input = form.querySelector('input[name="qty"]');
        if (!input) {
            return;
        }

        form.addEventListener('submit', (e) => {
            e.preventDefault();
        });

        const scheduleSync = () => {
            if (debounceTimers.has(form)) {
                clearTimeout(debounceTimers.get(form));
            }
            const t = setTimeout(() => {
                debounceTimers.delete(form);
                syncCartQtyToServer(form).catch(() => {
                    window.location.reload();
                });
            }, 400);
            debounceTimers.set(form, t);
        };

        input.addEventListener('input', () => {
            const row = form.closest('[data-cart-row]');
            clampCartQtyValue(input, row);
            recalcCartTotalsFromDom();
            scheduleSync();
        });

        input.addEventListener('blur', () => {
            const row = form.closest('[data-cart-row]');
            clampCartQtyValue(input, row);
            recalcCartTotalsFromDom();
            if (debounceTimers.has(form)) {
                clearTimeout(debounceTimers.get(form));
                debounceTimers.delete(form);
            }
            syncCartQtyToServer(form).catch(() => {
                window.location.reload();
            });
        });
    });
}

function initQtyRestrictedInputs() {
    document.querySelectorAll('.js-qty-restricted').forEach((input) => {
        input.setAttribute('min', '1');
        const cartRow = input.closest('[data-cart-row]');
        const maxAttr = input.dataset.maxQty || cartRow?.dataset.maxQty;
        const maxVal = parseInt(maxAttr, 10);
        input.setAttribute('max', Number.isFinite(maxVal) && maxVal > 0 ? String(maxVal) : '9999');

        input.addEventListener('keydown', (e) => {
            const allowedNav = ['Backspace', 'Delete', 'Tab', 'Escape', 'ArrowLeft', 'ArrowRight', 'Home', 'End'];
            if (allowedNav.includes(e.key)) {
                return;
            }
            if (e.ctrlKey || e.metaKey || e.altKey) {
                return;
            }
            if (e.key.length === 1 && !/[0-9]/.test(e.key)) {
                e.preventDefault();
            }
        });

        const applyQtyClamp = () => {
            const raw = String(input.value).replace(/\D/g, '');
            if (raw === '') {
                input.value = '';
                return;
            }
            let n = parseInt(raw, 10);
            if (n < 1) {
                n = 1;
            }
            const maxLimit = parseInt(input.getAttribute('max'), 10);
            const cap = Number.isFinite(maxLimit) && maxLimit > 0 ? maxLimit : 9999;
            if (n > cap) {
                n = cap;
            }
            input.value = String(n);
        };

        input.addEventListener('input', applyQtyClamp);

        input.addEventListener('blur', () => {
            if (input.value === '' || parseInt(input.value, 10) < 1) {
                input.value = '1';
            }
            applyQtyClamp();
        });
    });
}

function initDirectorCredentialsConfirm() {
    const forms = document.querySelectorAll('form.js-director-credentials-form');
    if (forms.length === 0) {
        return;
    }

    const backdrop = document.createElement('div');
    backdrop.className = 'confirm-modal-backdrop';
    backdrop.innerHTML = `
        <div class="confirm-modal">
            <p id="directorCredentialsConfirmText"></p>
            <div class="confirm-modal-buttons">
                <button type="button" class="btn-modal-confirm" id="directorCredentialsConfirmYes">Да</button>
                <button type="button" class="btn-modal-cancel" id="directorCredentialsConfirmNo">Нет</button>
            </div>
        </div>
    `;
    document.body.appendChild(backdrop);

    const textEl = document.getElementById('directorCredentialsConfirmText');
    const btnYes = document.getElementById('directorCredentialsConfirmYes');
    const btnNo = document.getElementById('directorCredentialsConfirmNo');
    let pendingForm = null;

    forms.forEach((form) => {
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            pendingForm = form;
            const label = form.dataset.staffRoleLabel || 'сотрудника';
            if (textEl) {
                textEl.textContent = `Вы точно хотите изменить логин и пароль у ${label}?`;
            }
            backdrop.classList.add('open');
        });
    });

    btnNo?.addEventListener('click', () => {
        pendingForm = null;
        backdrop.classList.remove('open');
    });

    btnYes?.addEventListener('click', () => {
        if (pendingForm) {
            const f = pendingForm;
            pendingForm = null;
            backdrop.classList.remove('open');
            f.submit();
        }
    });
}

function initDirectorStaffDeleteConfirm() {
    const forms = document.querySelectorAll('form.js-director-staff-delete-form');
    if (forms.length === 0) {
        return;
    }

    const backdrop = document.createElement('div');
    backdrop.className = 'confirm-modal-backdrop';
    backdrop.innerHTML = `
        <div class="confirm-modal">
            <p>Подтвердить удаление сотрудника</p>
            <div class="confirm-modal-buttons">
                <button type="button" class="btn-modal-confirm" id="directorStaffDeleteConfirmYes">Да</button>
                <button type="button" class="btn-modal-cancel" id="directorStaffDeleteConfirmNo">Нет</button>
            </div>
        </div>
    `;
    document.body.appendChild(backdrop);

    const btnYes = document.getElementById('directorStaffDeleteConfirmYes');
    const btnNo = document.getElementById('directorStaffDeleteConfirmNo');
    let pendingForm = null;

    forms.forEach((form) => {
        const trigger = form.querySelector('.js-director-staff-delete-trigger');
        trigger?.addEventListener('click', (e) => {
            e.preventDefault();
            pendingForm = form;
            backdrop.classList.add('open');
        });
    });

    btnNo?.addEventListener('click', () => {
        pendingForm = null;
        backdrop.classList.remove('open');
    });

    backdrop.addEventListener('click', (e) => {
        if (e.target === backdrop) {
            pendingForm = null;
            backdrop.classList.remove('open');
        }
    });

    btnYes?.addEventListener('click', () => {
        if (pendingForm) {
            const f = pendingForm;
            pendingForm = null;
            backdrop.classList.remove('open');
            f.submit();
        }
    });
}

function initCatalogProductModal() {
    const page = document.querySelector('[data-catalog-products-page]');
    const dataEl = document.getElementById('catalog-products-modal-data');
    const modal = document.getElementById('product-detail-modal');
    if (!page || !dataEl || !modal) {
        return;
    }

    let items = [];
    try {
        items = JSON.parse(dataEl.textContent || '[]');
    } catch {
        return;
    }

    const byId = new Map(items.map((p) => [String(p.id), p]));

    const img = modal.querySelector('.js-product-detail-modal-img');
    const title = modal.querySelector('.js-product-detail-modal-title');
    const priceEl = modal.querySelector('.js-product-detail-modal-price');
    const manufacturerEl = modal.querySelector('.js-product-detail-modal-manufacturer');
    const colorEl = modal.querySelector('.js-product-detail-modal-color');
    const dimensionsEl = modal.querySelector('.js-product-detail-modal-dimensions');
    const availabilityEl = modal.querySelector('.js-product-detail-modal-availability');
    const descriptionEl = modal.querySelector('.js-product-detail-modal-description');
    const descBlock = modal.querySelector('.product-detail-modal__description-block');
    const form = modal.querySelector('.js-product-detail-modal-form');
    const qtyInput = form?.querySelector('input[name="qty"]');
    const buyNowBtn = modal.querySelector('.js-product-detail-modal-buy-now');
    const galleryPrev = modal.querySelector('.js-product-detail-modal-gallery-prev');
    const galleryNext = modal.querySelector('.js-product-detail-modal-gallery-next');
    const galleryDots = modal.querySelector('.js-product-detail-modal-gallery-dots');

    let galleryImages = [];
    let galleryIndex = 0;

    function setMeta(el, text) {
        if (!el) {
            return;
        }
        const v = (text ?? '').trim();
        el.textContent = v || '—';
    }

    function setAvailabilityMeta(el, text, onOrder) {
        if (!el) {
            return;
        }
        const v = (text ?? '').trim();
        el.textContent = v || '—';
        el.classList.remove('product-availability__value--on-order', 'product-availability__value--in-stock');
        el.classList.add(onOrder ? 'product-availability__value--on-order' : 'product-availability__value--in-stock');
    }

    function buildGalleryList(product) {
        let list = Array.isArray(product.images) ? product.images.filter(Boolean) : [];
        if (list.length === 0 && product.image) {
            list = [product.image];
        }
        return list.length > 0 ? list : [CATALOG_PRODUCT_PLACEHOLDER_IMG];
    }

    function renderGalleryDots() {
        if (!galleryDots) {
            return;
        }
        galleryDots.innerHTML = '';
        const n = galleryImages.length;
        if (n <= 1) {
            galleryDots.hidden = true;
            return;
        }
        galleryDots.hidden = false;
        for (let i = 0; i < n; i += 1) {
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'product-detail-modal__gallery-dot' + (i === galleryIndex ? ' is-active' : '');
            b.setAttribute('aria-label', `Фото ${i + 1}`);
            b.dataset.galleryDot = String(i);
            galleryDots.appendChild(b);
        }
    }

    function showGalleryIndex(i) {
        if (!img || galleryImages.length === 0) {
            return;
        }
        const n = galleryImages.length;
        galleryIndex = ((i % n) + n) % n;
        img.src = galleryImages[galleryIndex];
        if (galleryPrev) {
            galleryPrev.hidden = n <= 1;
        }
        if (galleryNext) {
            galleryNext.hidden = n <= 1;
        }
        if (galleryDots) {
            galleryDots.querySelectorAll('.product-detail-modal__gallery-dot').forEach((dot, idx) => {
                dot.classList.toggle('is-active', idx === galleryIndex);
            });
        }
    }

    function openModal(product) {
        if (!img || !title || !priceEl || !form) {
            return;
        }
        galleryImages = buildGalleryList(product);
        galleryIndex = 0;
        renderGalleryDots();
        showGalleryIndex(0);

        img.alt = product.name || '';
        title.textContent = product.name || '';
        priceEl.textContent = product.priceFormatted || '';

        setMeta(manufacturerEl, product.manufacturer);
        setMeta(colorEl, product.color);
        setMeta(dimensionsEl, product.dimensions);
        setAvailabilityMeta(availabilityEl, product.availability, !!product.stockOnOrder);

        const desc = (product.description || '').trim();
        if (descBlock && descriptionEl) {
            if (desc) {
                descBlock.hidden = false;
                descriptionEl.textContent = desc;
            } else {
                descBlock.hidden = true;
                descriptionEl.textContent = '';
            }
        }

        form.action = product.cartUrl || '';
        if (buyNowBtn) {
            buyNowBtn.setAttribute('formaction', product.buyNowUrl || '');
        }
        if (qtyInput) {
            qtyInput.value = '1';
            const cap = product.stockOnOrder ? 9999 : (product.stockQty != null && product.stockQty > 0 ? Math.min(9999, product.stockQty) : 9999);
            qtyInput.max = String(cap);
            qtyInput.min = '1';
            if (!product.stockOnOrder && product.stockQty != null && product.stockQty > 0) {
                qtyInput.dataset.maxQty = String(Math.min(9999, product.stockQty));
            } else {
                delete qtyInput.dataset.maxQty;
            }
            let q = parseInt(qtyInput.value, 10);
            if (!Number.isFinite(q) || q < 1) {
                q = 1;
            }
            if (q > cap) {
                q = cap;
            }
            qtyInput.value = String(q);
        }

        modal.hidden = false;
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        modal.hidden = true;
        document.body.style.overflow = '';
    }

    function openById(id) {
        const product = byId.get(String(id));
        if (product) {
            openModal(product);
        }
    }

    galleryPrev?.addEventListener('click', () => {
        showGalleryIndex(galleryIndex - 1);
    });
    galleryNext?.addEventListener('click', () => {
        showGalleryIndex(galleryIndex + 1);
    });
    galleryDots?.addEventListener('click', (e) => {
        const t = e.target.closest('[data-gallery-dot]');
        if (!t) {
            return;
        }
        const idx = parseInt(t.dataset.galleryDot, 10);
        if (Number.isFinite(idx)) {
            showGalleryIndex(idx);
        }
    });

    page.querySelectorAll('.js-catalog-product-card').forEach((card) => {
        card.addEventListener('click', (e) => {
            if (e.target.closest('.js-catalog-product-card-cart')) {
                return;
            }
            openById(card.dataset.materialId);
        });
        card.addEventListener('keydown', (e) => {
            if (e.target.closest('.js-catalog-product-card-cart')) {
                return;
            }
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                openById(card.dataset.materialId);
            }
        });
    });

    modal.querySelectorAll('.js-product-detail-modal-close').forEach((el) => {
        el.addEventListener('click', closeModal);
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.hidden) {
            closeModal();
        }
    });
}

function initPriceRangeDual() {
    const root = document.querySelector('.js-price-range');
    if (!root) {
        return;
    }

    const minBound = Number(root.dataset.min || 0);
    const maxBound = Number(root.dataset.max || 100000);
    const inputFrom = root.querySelector('input[name="price_from"]');
    const inputTo = root.querySelector('input[name="price_to"]');
    const rangeFrom = root.querySelector('.js-range-from');
    const rangeTo = root.querySelector('.js-range-to');
    const clearBtn = document.querySelector('.js-price-clear');

    if (!inputFrom || !inputTo || !rangeFrom || !rangeTo) {
        return;
    }

    rangeFrom.min = String(minBound);
    rangeFrom.max = String(maxBound);
    rangeTo.min = String(minBound);
    rangeTo.max = String(maxBound);
    inputFrom.min = minBound;
    inputFrom.max = maxBound;
    inputTo.min = minBound;
    inputTo.max = maxBound;

    function clamp(n, a, b) {
        return Math.max(a, Math.min(b, n));
    }

    function syncFromInputs() {
        let f = Math.round(Number(inputFrom.value));
        let t = Math.round(Number(inputTo.value));
        f = clamp(f, minBound, maxBound);
        t = clamp(t, minBound, maxBound);
        if (f > t) {
            const x = f;
            f = t;
            t = x;
        }
        inputFrom.value = f;
        inputTo.value = t;
        rangeFrom.value = String(f);
        rangeTo.value = String(t);
    }

    syncFromInputs();

    rangeFrom.addEventListener('input', () => {
        let f = Math.round(Number(rangeFrom.value));
        let t = Math.round(Number(rangeTo.value));
        if (f > t) {
            rangeFrom.value = String(t);
            f = t;
        }
        inputFrom.value = f;
    });

    rangeTo.addEventListener('input', () => {
        let f = Math.round(Number(rangeFrom.value));
        let t = Math.round(Number(rangeTo.value));
        if (t < f) {
            rangeTo.value = String(f);
            t = f;
        }
        inputTo.value = t;
    });

    inputFrom.addEventListener('input', () => {
        let f = Math.round(Number(inputFrom.value));
        f = clamp(f, minBound, maxBound);
        let t = Math.round(Number(inputTo.value));
        if (f > t) {
            f = t;
        }
        inputFrom.value = f;
        rangeFrom.value = String(f);
    });

    inputTo.addEventListener('input', () => {
        let t = Math.round(Number(inputTo.value));
        t = clamp(t, minBound, maxBound);
        let f = Math.round(Number(inputFrom.value));
        if (t < f) {
            t = f;
        }
        inputTo.value = t;
        rangeTo.value = String(t);
    });

    clearBtn?.addEventListener('click', (e) => {
        e.preventDefault();
        inputFrom.value = minBound;
        inputTo.value = maxBound;
        rangeFrom.value = String(minBound);
        rangeTo.value = String(maxBound);
    });
}

function initCatalogProductCardSearch() {
    document.querySelectorAll('[data-catalog-product-search-root]').forEach((root) => {
        const input = root.querySelector('.js-catalog-product-search-input');
        const clearBtn = root.querySelector('.js-catalog-product-search-clear');
        const emptyNote = root.querySelector('.js-catalog-product-search-empty');
        const cards = root.querySelectorAll('.product-card[data-product-name]');
        if (!input) {
            return;
        }

        function syncClearBtn() {
            if (!clearBtn) {
                return;
            }
            clearBtn.hidden = input.value.length === 0;
        }

        function applyFilter() {
            if (cards.length === 0) {
                if (emptyNote) {
                    emptyNote.hidden = true;
                }
                return;
            }
            const q = input.value.trim().toLowerCase();
            let visible = 0;
            cards.forEach((card) => {
                const raw = card.getAttribute('data-product-name') || '';
                const name = raw.toLowerCase();
                const match = !q || name.includes(q);
                card.hidden = !match;
                if (match) {
                    visible += 1;
                }
            });
            if (emptyNote) {
                emptyNote.hidden = !(q.length > 0 && visible === 0);
            }
        }

        function onInput() {
            applyFilter();
            syncClearBtn();
        }

        input.addEventListener('input', onInput);
        clearBtn?.addEventListener('click', () => {
            input.value = '';
            input.focus();
            onInput();
        });

        syncClearBtn();
        applyFilter();
    });
}

function initCreatorTableSearch() {
    document.querySelectorAll('[data-creator-table-search-root]').forEach((root) => {
        const input = root.querySelector('.js-catalog-product-search-input');
        const clearBtn = root.querySelector('.js-catalog-product-search-clear');
        const emptyNote = root.querySelector('.js-catalog-product-search-empty');
        const table = root.querySelector('[data-creator-table-search-table]');
        if (!input || !table) {
            return;
        }

        const rows = table.querySelectorAll('tbody tr[data-search-name]');

        function syncClearBtn() {
            if (!clearBtn) {
                return;
            }
            clearBtn.hidden = input.value.length === 0;
        }

        function applyFilter() {
            const q = input.value.trim().toLowerCase();
            let visible = 0;
            rows.forEach((row) => {
                const raw = row.getAttribute('data-search-name') || '';
                const match = !q || raw.toLowerCase().includes(q);
                row.hidden = !match;
                if (match) {
                    visible += 1;
                }
            });
            if (emptyNote) {
                emptyNote.hidden = !(q.length > 0 && visible === 0);
            }
        }

        function onInput() {
            applyFilter();
            syncClearBtn();
        }

        input.addEventListener('input', onInput);
        clearBtn?.addEventListener('click', () => {
            input.value = '';
            input.focus();
            onInput();
        });

        syncClearBtn();
        applyFilter();
    });
}

function initManagerClientSearch() {
    document.querySelectorAll('[data-manager-client-search]').forEach((form) => {
        const input = form.querySelector('.js-manager-client-search-input');
        const clearBtn = form.querySelector('.js-manager-client-search-clear');
        if (!input) {
            return;
        }

        function syncClearBtn() {
            if (!clearBtn) {
                return;
            }
            clearBtn.hidden = input.value.trim().length === 0;
        }

        clearBtn?.addEventListener('click', () => {
            input.value = '';
            syncClearBtn();
            if (form.getAttribute('action')) {
                const url = new URL(form.getAttribute('action'), window.location.origin);
                url.search = '';
                window.location.href = url.toString();
            } else {
                form.submit();
            }
        });

        input.addEventListener('input', syncClearBtn);
        syncClearBtn();
    });
}

function initAuthPasswordToggle() {
    document.querySelectorAll('.js-auth-password-toggle').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-target');
            const input = targetId ? document.getElementById(targetId) : null;
            if (!input) {
                return;
            }
            const visible = input.type === 'password';
            input.type = visible ? 'text' : 'password';
            btn.classList.toggle('is-visible', visible);
            btn.setAttribute('aria-label', visible ? 'Скрыть пароль' : 'Показать пароль');
        });
    });
}

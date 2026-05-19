@php
    if (isset($material)) {
        $availabilityLine = $material->availabilityLineForCatalog();
        $onOrder = $material->isOnOrder();
    } else {
        $availabilityLine = $availabilityLine ?? '—';
        $onOrder = (bool) ($onOrder ?? false);
    }
    $extraClass = trim((string) ($extraClass ?? ''));
@endphp
<p class="product-availability{{ $extraClass !== '' ? ' '.$extraClass : '' }}">
    <span class="product-availability__label">Наличие:</span>
    <span class="product-availability__value {{ $onOrder ? 'product-availability__value--on-order' : 'product-availability__value--in-stock' }}">{{ $availabilityLine }}</span>
</p>

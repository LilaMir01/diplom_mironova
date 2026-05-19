@extends('layouts.app')

@section('title', 'Аналитика — Альта Дизайн')

@section('content')
<div class="stores-page analytics-page catalog-products-page" data-analytics-page>
    <h1 class="catalog-section-title">Аналитика</h1>

    <p class="analytics-export-row">
        <a href="{{ route('analytics.export') }}" class="btn-add">Скачать отчёт по аналитике</a>
    </p>

    <section class="stores-block">
        <h2>Самые популярные товары</h2>
        <p class="analytics-chart-note">По суммарному количеству единиц во всех заказах.</p>

        @if($popularProducts->total() === 0)
            <p class="analytics-stat">Пока нет данных о продажах.</p>
        @else
            <div class="analytics-popular-table-wrap">
                <table class="data-table analytics-popular-table">
                    <thead>
                        <tr>
                            <th>№</th>
                            <th>Фото</th>
                            <th>Товар</th>
                            <th>Тип материала</th>
                            <th>Производитель</th>
                            <th>Продано, шт.</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($popularProducts as $row)
                            @php
                                $m = $row['material'];
                                $rank = ($popularProducts->currentPage() - 1) * $popularProducts->perPage() + $loop->iteration;
                            @endphp
                            <tr>
                                <td>{{ $rank }}</td>
                                <td class="products-table__img-cell">
                                    @if($m && $m->image_url)
                                        <img src="{{ $m->image_url }}" alt="" class="products-table__thumb" width="56" height="56" loading="lazy">
                                    @else
                                        <span class="products-table__no-img">—</span>
                                    @endif
                                </td>
                                <td>{{ $m?->product_name ?? ($row['label'] ?? '—') }}</td>
                                <td>{{ $m?->materialType?->name ?? '—' }}</td>
                                <td>{{ $m?->manufacturer?->name ?? '—' }}</td>
                                <td><strong>{{ number_format((int) $row['sold_qty'], 0, '.', ' ') }}</strong></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($popularProducts->hasPages())
                <div class="products-pagination analytics-popular-pagination">
                    {{ $popularProducts->links('pagination::default') }}
                </div>
            @endif
        @endif
    </section>

    <section class="stores-block">
        <h2>Посещаемость сайта</h2>
        <p class="analytics-chart-note">Посещения пользователей по месяцам за {{ $chartYear }} год</p>
        <div class="analytics-visits-chart" role="img" aria-label="График посещаемости сайта по месяцам">
            <div class="analytics-visits-chart__legend">
                <span class="analytics-visits-chart__legend-item"><i style="background:#FF8C6D"></i> Посещения пользователей</span>
            </div>
            <svg class="analytics-visits-chart__svg js-analytics-visits-svg" viewBox="0 0 900 280" preserveAspectRatio="none"></svg>
        </div>
        <script type="application/json" id="analytics-visits-data">@json($siteVisitsByMonth)</script>
    </section>

    <section class="stores-block analytics-devices-block">
        <div class="analytics-devices-block__header">
            <div>
                <h2>Тип устройства</h2>
                <p class="analytics-chart-note analytics-chart-note--left">Визиты за {{ $chartYear }} год</p>
                @if(collect($deviceTypes)->sum('count') === 0)
                    <p class="analytics-chart-note analytics-chart-note--left">Данные появятся после посещений сайта пользователями.</p>
                @endif
            </div>
        </div>
        <div class="analytics-devices-layout">
            @php
                $deviceVisitsTotal = collect($deviceTypes)->sum('count');
                $donutOffset = 0;
                $donutGradient = [];
                foreach ($deviceTypes as $device) {
                    if ($device['percent'] <= 0) {
                        continue;
                    }
                    $donutGradient[] = $device['color'].' '.$donutOffset.'% '.($donutOffset + $device['percent']).'%';
                    $donutOffset += $device['percent'];
                }
            @endphp
            <div
                class="analytics-donut{{ $deviceVisitsTotal === 0 ? ' analytics-donut--empty' : '' }}"
                @if($deviceVisitsTotal > 0)
                    style="background: conic-gradient({{ implode(', ', $donutGradient) }});"
                @endif
                role="img"
                aria-label="Распределение визитов по типу устройства"
            ></div>
            <ul class="analytics-donut-legend">
                @foreach($deviceTypes as $device)
                    <li class="analytics-donut-legend__item">
                        <span class="analytics-donut-legend__dot" style="background: {{ $device['color'] }}"></span>
                        <span class="analytics-donut-legend__label">{{ $device['label'] }}</span>
                        <span class="analytics-donut-legend__value">{{ number_format($device['percent'], $device['percent'] < 1 ? 2 : 1, '.', '') }}%</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <section class="stores-block">
        <h2>Количество продаж</h2>
        <p class="analytics-chart-note">Оформленные заказы по месяцам за {{ $chartYear }} год</p>
        <div class="analytics-reg-chart analytics-reg-chart--sales analytics-sales-chart" role="img" aria-label="График количества продаж по месяцам">
            @foreach($salesByMonth as $row)
                @php
                    $h = $maxMonthlySales > 0 ? round(($row['count'] / $maxMonthlySales) * 100) : 0;
                @endphp
                <div class="analytics-reg-chart__col">
                    <div class="analytics-reg-chart__bar-wrap">
                        <span class="analytics-reg-chart__value">{{ $row['count'] }}</span>
                        <div class="analytics-reg-chart__bar" style="height: {{ $h }}%;"></div>
                    </div>
                    <span class="analytics-reg-chart__month">{{ $row['label'] }}</span>
                </div>
            @endforeach
        </div>
    </section>
</div>
@endsection

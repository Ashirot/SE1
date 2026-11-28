@extends('layouts.app')

@section('title', 'Commodity prices')
@section('section', 'Commodity prices')

@section('content')
    <div class="page-heading">
        <div>
            <div class="eyebrow"><span class="eyebrow-line"></span> PRICE REGISTER</div>
            <h1>Commodity <span class="heading-accent">prices.</span></h1>
            <p class="page-subtitle">Browse field observations and compare them with SRP and MSRP references.</p>
        </div>
        <div class="heading-actions">
            <span class="demo-badge"><span></span> Illustrative demo data</span>
            <a class="button button-primary" href="{{ route('prices.create') }}"><span class="button-plus">+</span> Capture a price</a>
        </div>
    </div>
    <section class="notice-banner" aria-label="Data notice">
        <span class="notice-icon" aria-hidden="true">i</span>
        <p><strong>Prototype preview.</strong> All listed prices are illustrative sample data and are not official DA market reports.</p>
        <a href="{{ route('reports.export') }}">Download CSV <span aria-hidden="true">→</span></a>
    </section>
    <section class="panel register-panel">
        <form class="filter-form" method="GET" action="{{ route('prices.index') }}">
            <label class="search-field">
                <span class="sr-only">Search markets or cities</span>
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5"/></svg>
                <input type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Search market or city">
            </label>
            <label class="filter-select"><span class="sr-only">Commodity</span><select name="commodity"><option value="">All commodities</option>@foreach ($commodities as $commodity)<option value="{{ $commodity }}" @selected(($filters['commodity'] ?? '') === $commodity)>{{ $commodity }}</option>@endforeach</select></label>
            <label class="filter-select"><span class="sr-only">Goods category</span><select name="goods_category"><option value="">All goods</option>@foreach (['Dry Goods', 'Wet Goods'] as $goodsCategory)<option value="{{ $goodsCategory }}" @selected(($filters['goods_category'] ?? '') === $goodsCategory)>{{ $goodsCategory }}</option>@endforeach</select></label>
            <label class="filter-select"><span class="sr-only">Region</span><select name="region"><option value="">All regions</option>@foreach ($regions as $region)<option value="{{ $region }}" @selected(($filters['region'] ?? '') === $region)>{{ $region }}</option>@endforeach</select></label>
            <label class="filter-select"><span class="sr-only">Market type</span><select name="market_type"><option value="">All market types</option>@foreach (['Farmgate', 'Wholesale', 'Retail'] as $marketType)<option value="{{ $marketType }}" @selected(($filters['market_type'] ?? '') === $marketType)>{{ $marketType }}</option>@endforeach</select></label>
            <button class="button button-filter" type="submit">Apply filters</button>
            @if ($filters !== [])
                <a class="clear-filters" href="{{ route('prices.index') }}">Clear</a>
            @endif
        </form>
        <div class="register-summary"><span><strong>{{ $prices->total() }}</strong> observations</span><span>Sorted by most recent</span></div>
        <div class="table-wrap">
            <table class="data-table register-table">
                <thead><tr><th>COMMODITY</th><th>GOODS TYPE</th><th>MARKET TYPE</th><th>MARKET &amp; REGION</th><th>OBSERVED</th><th>PRICE / UNIT</th><th>SRP / MSRP</th><th>STATUS</th></tr></thead>
                <tbody>
                    @forelse ($prices as $price)
                        <tr>
                            <td><span class="commodity-name">{{ $price->commodity }}</span></td>
                            <td><span @class([
                                'market-type-pill',
                                'goods-type-dry' => $price->goods_category === 'Dry Goods',
                                'goods-type-wet' => $price->goods_category === 'Wet Goods',
                            ])>{{ $price->goods_category ?? 'Unclassified' }}</span></td>
                            <td><span class="market-type-pill">{{ $price->market_type }}</span></td>
                            <td><span class="market-name">{{ $price->market_name }}</span><span class="table-sub">{{ $price->city }}, {{ $price->region }}</span></td>
                            <td><span class="date-cell">{{ $price->observed_on->format('M j, Y') }}</span></td>
                            <td><strong class="price-cell">₱{{ number_format((float) $price->price, 2) }}</strong><span class="table-sub">{{ $price->unit }}</span></td>
                            <td>@if ($price->reference_price)<span class="reference-cell">{{ $price->reference_label }} · ₱{{ number_format((float) $price->reference_price, 2) }}</span>@else<span class="muted-cell">Not set</span>@endif</td>
                            <td>@if (!$price->reference_price)<span class="status-badge status-neutral"><i></i> No reference</span>@elseif ($price->isAboveReference())<span class="status-badge status-alert"><i></i> Review</span>@else<span class="status-badge status-ok"><i></i> Within range</span>@endif</td>
                        </tr>
                    @empty
                        <tr><td class="table-empty" colspan="8">No matching observations. Try changing the filters or capture a new price.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($prices->hasPages())
            <div class="pagination-wrap">{{ $prices->links() }}</div>
        @endif
        <div class="table-foot"><span>Illustrative sample data · Not an official DA publication</span><a href="{{ route('reports.export') }}">Export all observations <span aria-hidden="true">→</span></a></div>
    </section>
    <footer class="page-footer"><span>AgriWatch <span class="footer-divider">·</span> Price monitoring prototype</span><span>Sample data only <span class="footer-divider">·</span> Not an official DA publication</span></footer>
@endsection

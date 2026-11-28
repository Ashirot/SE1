@extends('layouts.app')

@section('title', 'National overview')
@section('section', 'National overview')

@section('content')
    <div class="page-heading">
        <div>
            <div class="eyebrow"><span class="eyebrow-line"></span> SATURDAY, {{ strtoupper(now()->format('F j, Y')) }}</div>
            <h1>{{ now()->hour < 12 ? 'Good morning' : (now()->hour < 18 ? 'Good afternoon' : 'Good evening') }}, <span class="heading-accent">monitor.</span></h1>
            <p class="page-subtitle">A clear view of agricultural prices across the Philippines.</p>
        </div>
        <div class="heading-actions">
            <span class="demo-badge"><span></span> Illustrative demo data</span>
            <a class="button button-primary" href="{{ route('prices.create') }}">
                <span class="button-plus">+</span> Capture a price
            </a>
        </div>
    </div>

    <section class="notice-banner" aria-label="Data notice">
        <span class="notice-icon" aria-hidden="true">i</span>
        <p><strong>Prototype preview.</strong> The prices shown are illustrative sample data, not official Department of Agriculture market reports.</p>
        <a href="{{ route('prices.index') }}">Explore prices <span aria-hidden="true">→</span></a>
    </section>

    <section class="stats-grid" aria-label="Monitoring summary">
        <article class="stat-card">
            <div class="stat-top"><span class="stat-label">PRICE OBSERVATIONS</span><span class="stat-icon stat-icon-green" aria-hidden="true">↗</span></div>
            <div class="stat-value">{{ number_format($stats['observations']) }}</div>
            <div class="stat-foot"><span class="stat-note">Logged today</span><span class="stat-foot-label">across all commodities</span></div>
        </article>
        <article class="stat-card">
            <div class="stat-top"><span class="stat-label">MARKETS MONITORED</span><span class="stat-icon stat-icon-blue" aria-hidden="true">⌖</span></div>
            <div class="stat-value">{{ number_format($stats['markets']) }}</div>
            <div class="stat-foot"><span class="status-positive"><span></span> Reporting today</span><span class="stat-foot-label">sample markets</span></div>
        </article>
        <article class="stat-card stat-card-alert">
            <div class="stat-top"><span class="stat-label">REFERENCE PRICE ALERTS</span><span class="stat-icon stat-icon-amber" aria-hidden="true">!</span></div>
            <div class="stat-value">{{ number_format($stats['alerts']) }}</div>
            <div class="stat-foot"><span class="stat-note">Above SRP / MSRP</span><span class="stat-foot-label">requires review</span></div>
        </article>
        <article class="stat-card stat-card-target">
            <div class="stat-top"><span class="stat-label">PUBLISHING GOAL</span><span class="stat-icon stat-icon-lime" aria-hidden="true">◷</span></div>
            <div class="stat-value stat-value-target">24<span> hrs</span></div>
            <div class="stat-foot"><span class="stat-note">Capture to publication</span><span class="stat-foot-label">project target</span></div>
        </article>
    </section>

    <section class="goods-highlights" aria-label="Dry and wet goods highlights">
        <div class="goods-highlights-heading">
            <div class="panel-kicker">CATEGORY HIGHLIGHTS</div>
            <h2>Dry and wet goods</h2>
        </div>
        <div class="goods-highlight-grid">
            @foreach ($goodsHighlights as $goodsHighlight)
                <a class="goods-highlight {{ $goodsHighlight['category'] === 'Dry Goods' ? 'goods-highlight-dry' : 'goods-highlight-wet' }}"
                    href="{{ route('prices.index', ['goods_category' => $goodsHighlight['category']]) }}">
                    <div class="goods-highlight-top">
                        <div>
                            <span class="goods-highlight-category">{{ $goodsHighlight['category'] }}</span>
                            <div class="goods-highlight-stats">
                                <span><strong>{{ number_format($goodsHighlight['observations']) }}</strong> {{ $goodsHighlight['observations'] === 1 ? 'observation' : 'observations' }}</span>
                                <span><strong>{{ number_format($goodsHighlight['commodities']) }}</strong> {{ $goodsHighlight['commodities'] === 1 ? 'commodity' : 'commodities' }}</span>
                            </div>
                        </div>
                        <span class="goods-highlight-arrow" aria-hidden="true">→</span>
                    </div>
                    @if ($goodsHighlight['latest'])
                        <div class="goods-highlight-latest">
                            <span class="goods-highlight-label">LATEST OBSERVATION</span>
                            <div class="goods-highlight-price-row">
                                <strong>{{ $goodsHighlight['latest']->commodity }}</strong>
                                <span>₱{{ number_format((float) $goodsHighlight['latest']->price, 2) }} <small>{{ $goodsHighlight['latest']->unit }}</small></span>
                            </div>
                            <span class="goods-highlight-market">{{ $goodsHighlight['latest']->market_name }} · {{ $goodsHighlight['latest']->region }} · {{ $goodsHighlight['latest']->observed_on->format('M j, Y') }}</span>
                        </div>
                    @else
                        <div class="goods-highlight-empty">No observations recorded yet.</div>
                    @endif
                    <span class="goods-highlight-link">View {{ strtolower($goodsHighlight['category']) }} prices <span aria-hidden="true">→</span></span>
                </a>
            @endforeach
        </div>
    </section>

    <section class="content-grid">
        <article class="panel trend-panel">
            <div class="panel-heading">
                <div>
                    <div class="panel-kicker">PRICE MOVEMENT</div>
                    <h2>Rice, one week at a glance</h2>
                    <p class="panel-description">Retail · NCR · Commonwealth Public Market</p>
                </div>
                <span class="chart-unit">PHP / KG</span>
            </div>
            <div class="trend-legend"><span class="legend-dot"></span> Well-milled rice <span class="legend-reference"></span> Reference price · ₱45.00</div>
            <div class="chart-area">
                <div class="chart-y-labels" aria-hidden="true"><span>₱48</span><span>₱46</span><span>₱44</span></div>
                <div class="chart-grid">
                    <div class="chart-guideline guideline-one"><span>SRP ₱45</span></div>
                    <div class="chart-bars" role="img" aria-label="Illustrative well-milled rice retail prices over the last seven days">
                        @foreach ($trend as $day)
                            <div class="chart-day">
                                @if ($day['price'] !== null)
                                    <span class="chart-bar {{ $day['price'] > 45 ? 'chart-bar-alert' : '' }}" style="--bar-height: {{ $day['height'] }}%" title="₱{{ number_format($day['price'], 2) }} per kg"></span>
                                    <span class="chart-tooltip">₱{{ number_format($day['price'], 2) }}</span>
                                @else
                                    <span class="chart-bar chart-bar-empty" aria-label="No observation"></span>
                                @endif
                                <span class="chart-date">{{ $day['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="chart-caption"><span>Daily retail observations</span><span>Latest sample: {{ now()->format('M j') }}</span></div>
        </article>

        <article class="panel alerts-panel">
            <div class="panel-heading panel-heading-compact">
                <div>
                    <div class="panel-kicker">NEEDS ATTENTION</div>
                    <h2>Price watch</h2>
                </div>
                <span class="count-badge">{{ $stats['alerts'] }} <span>today</span></span>
            </div>
            @forelse ($alerts as $alert)
                @php($overPercent = $alert->reference_price > 0 ? (($alert->price - $alert->reference_price) / $alert->reference_price) * 100 : 0)
                <div class="alert-item">
                    <div class="alert-indicator" aria-hidden="true">!</div>
                    <div class="alert-copy">
                        <div class="alert-title-row"><strong>{{ $alert->commodity }}</strong><span class="alert-over">+{{ number_format($overPercent, 1) }}%</span></div>
                        <p>{{ $alert->market_name }} <span>·</span> {{ $alert->region }}</p>
                        <div class="alert-price-row"><span>₱{{ number_format((float) $alert->price, 2) }} / kg</span><span>{{ $alert->reference_label }} ₱{{ number_format((float) $alert->reference_price, 2) }}</span></div>
                    </div>
                </div>
            @empty
                <div class="empty-state"><span class="empty-check">✓</span><strong>No reference alerts today</strong><span>New alerts will appear here when prices exceed a reference.</span></div>
            @endforelse
            <a class="panel-link" href="{{ route('prices.index') }}">Review all price observations <span aria-hidden="true">→</span></a>
        </article>
    </section>

    <section class="content-grid lower-grid">
        <article class="panel prices-panel">
            <div class="panel-heading panel-heading-table">
                <div>
                    <div class="panel-kicker">LATEST FIELD REPORTS</div>
                    <h2>Recent price observations</h2>
                </div>
                <a class="text-link" href="{{ route('prices.index') }}">View all prices <span aria-hidden="true">→</span></a>
            </div>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr><th>COMMODITY</th><th>MARKET &amp; REGION</th><th>PRICE</th><th>REFERENCE</th><th>STATUS</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($latestPrices as $price)
                            <tr>
                                <td><span class="commodity-name">{{ $price->commodity }}</span><span class="table-sub">{{ $price->market_type }} price</span></td>
                                <td><span class="market-name">{{ $price->market_name }}</span><span class="table-sub">{{ $price->city }}, {{ $price->region }}</span></td>
                                <td><strong class="price-cell">₱{{ number_format((float) $price->price, 2) }}</strong><span class="table-sub">per kg</span></td>
                                <td>@if ($price->reference_price)<span class="reference-cell">{{ $price->reference_label }} ₱{{ number_format((float) $price->reference_price, 2) }}</span>@else<span class="muted-cell">Not set</span>@endif</td>
                                <td>@if (!$price->reference_price)<span class="status-badge status-neutral"><i></i> No reference</span>@elseif ($price->isAboveReference())<span class="status-badge status-alert"><i></i> Review</span>@else<span class="status-badge status-ok"><i></i> Within range</span>@endif</td>
                            </tr>
                        @empty
                            <tr><td class="table-empty" colspan="5">No observations yet. Capture the first market price to get started.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="table-foot"><span>Showing the most recent field observations</span><a href="{{ route('prices.index') }}">Open price register <span aria-hidden="true">→</span></a></div>
        </article>

        <article class="panel regions-panel" id="regions">
            <div class="panel-heading panel-heading-compact">
                <div>
                    <div class="panel-kicker">FIELD COVERAGE</div>
                    <h2>Regional activity</h2>
                </div>
                <a class="icon-link" href="{{ route('prices.index') }}" aria-label="View all regions">↗</a>
            </div>
            @php($regionColors = ['region-green', 'region-blue', 'region-purple', 'region-amber', 'region-teal'])
            @forelse ($regions as $index => $region)
                <a class="region-row" href="{{ route('prices.index', ['region' => $region->region]) }}">
                    <span class="region-marker {{ $regionColors[$index % count($regionColors)] }}">{{ str($region->region)->substr(0, 1) }}</span>
                    <span class="region-copy"><strong>{{ $region->region }}</strong><small>Reporting region</small></span>
                    <span class="region-count">{{ $region->observations }} <small>updates</small></span>
                    <span class="region-arrow" aria-hidden="true">→</span>
                </a>
            @empty
                <div class="empty-region">Regional updates will appear here.</div>
            @endforelse
            <div class="region-foot"><span class="online-dot"></span> {{ $regions->count() }} regions reporting today</div>
        </article>
    </section>

    <footer class="page-footer">
        <span>AgriWatch <span class="footer-divider">·</span> Price monitoring prototype</span>
        <span>Sample data only <span class="footer-divider">·</span> Not an official DA publication</span>
    </footer>
@endsection

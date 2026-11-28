@extends('layouts.app')

@section('title', 'Capture a price')
@section('section', 'Field capture')

@section('content')
    <div class="page-heading">
        <div>
            <div class="eyebrow"><span class="eyebrow-line"></span> FIELD OPERATIONS</div>
            <h1>Capture a <span class="heading-accent">price.</span></h1>
            <p class="page-subtitle">Record a market observation for review and monitoring.</p>
        </div>
        <div class="heading-actions"><span class="demo-badge"><span></span> Illustrative prototype</span></div>
    </div>

    <div class="capture-layout">
        <section class="panel capture-panel">
            @if (session('status'))
                <div class="form-success" role="status"><span>✓</span>{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="form-errors" role="alert">
                    <strong>Please check the details below.</strong>
                    <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
            <div class="form-section-heading">
                <span class="form-step">01</span>
                <div><h2>Market observation</h2><p>Enter the price exactly as displayed or reported at the market.</p></div>
            </div>
            <form method="POST" action="{{ route('prices.store') }}" class="capture-form" data-capture-form>
                @csrf
                <div class="form-grid">
                    <label class="form-field form-field-wide">
                        <span>Commodity <b>*</b></span>
                        <select name="commodity" required>
                            <option value="">Choose a commodity</option>
                            @foreach ($commodities as $commodity)
                                <option value="{{ $commodity }}" @selected(old('commodity') === $commodity)>{{ $commodity }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="form-field">
                        <span>Goods category <b>*</b></span>
                        <select name="goods_category" required>
                            <option value="">Choose category</option>
                            @foreach (['Dry Goods', 'Wet Goods'] as $goodsCategory)
                                <option value="{{ $goodsCategory }}" @selected(old('goods_category') === $goodsCategory)>{{ $goodsCategory }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="form-field">
                        <span>Market level <b>*</b></span>
                        <select name="market_type" required>
                            <option value="">Choose level</option>
                            @foreach (['Farmgate', 'Wholesale', 'Retail'] as $marketType)
                                <option value="{{ $marketType }}" @selected(old('market_type') === $marketType)>{{ $marketType }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="form-field">
                        <span>Date observed <b>*</b></span>
                        <input type="date" name="observed_on" value="{{ old('observed_on', now()->toDateString()) }}" max="{{ now()->toDateString() }}" required>
                    </label>
                    <label class="form-field form-field-wide">
                        <span>Market name <b>*</b></span>
                        <input type="text" name="market_name" value="{{ old('market_name') }}" placeholder="e.g. Commonwealth Public Market" maxlength="160" required>
                    </label>
                    <label class="form-field">
                        <span>City or municipality <b>*</b></span>
                        <input type="text" name="city" value="{{ old('city') }}" placeholder="e.g. Quezon City" maxlength="120" required>
                    </label>
                    <label class="form-field">
                        <span>Region <b>*</b></span>
                        <select name="region" required>
                            <option value="">Choose a region</option>
                            @foreach ($regions as $region)
                                <option value="{{ $region }}" @selected(old('region') === $region)>{{ $region }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>

                <div class="form-section-heading form-section-spaced">
                    <span class="form-step">02</span>
                    <div><h2>Price &amp; reference</h2><p>Use the local currency and unit shown by the market.</p></div>
                </div>
                <div class="form-grid">
                    <label class="form-field">
                        <span>Observed price <b>*</b></span>
                        <span class="input-with-prefix"><span>₱</span><input type="number" name="price" value="{{ old('price') }}" placeholder="0.00" min="0.01" step="0.01" required></span>
                    </label>
                    <label class="form-field">
                        <span>Unit <b>*</b></span>
                        <input type="text" name="unit" value="{{ old('unit', 'PHP / kg') }}" placeholder="e.g. PHP / kg" maxlength="40" required>
                    </label>
                    <label class="form-field">
                        <span>Reference type</span>
                        <select name="reference_label">
                            <option value="">No reference</option>
                            <option value="SRP" @selected(old('reference_label') === 'SRP')>SRP</option>
                            <option value="MSRP" @selected(old('reference_label') === 'MSRP')>MSRP</option>
                        </select>
                    </label>
                    <label class="form-field">
                        <span>Reference price</span>
                        <span class="input-with-prefix"><span>₱</span><input type="number" name="reference_price" value="{{ old('reference_price') }}" placeholder="Optional" min="0.01" step="0.01"></span>
                    </label>
                    <label class="form-field form-field-wide">
                        <span>Source or field monitor <b>*</b></span>
                        <input type="text" name="source" value="{{ old('source', 'Field monitor') }}" placeholder="e.g. Field monitor" maxlength="160" required>
                        <small>Do not include personal or sensitive information.</small>
                    </label>
                </div>
                <div class="capture-actions">
                    <a class="button button-secondary" href="{{ route('prices.index') }}">Cancel</a>
                    <button class="button button-primary" type="submit"><span class="button-plus">+</span> Save observation</button>
                </div>
                <div class="capture-status" data-capture-status role="status" aria-live="polite"></div>
            </form>
        </section>

        <aside class="capture-aside">
            <div class="panel sync-panel">
                <div class="sync-icon" aria-hidden="true">↻</div>
                <h2>Field-ready capture</h2>
                <p>Drafts entered offline are saved on this device and queued for submission when your connection returns.</p>
                <div class="connection-status" data-connection-status><span class="online-dot"></span><span>Checking connection…</span></div>
            </div>
            <div class="capture-tip">
                <span class="tip-icon" aria-hidden="true">i</span>
                <div><strong>Use verified references</strong><p>SRP and MSRP comparisons are only meaningful when the reference applies to this commodity, market level and date.</p></div>
            </div>
            <div class="capture-demo-note"><strong>Prototype mode</strong><p>Sample records are illustrative. This demo does not authenticate monitors or replace official data validation.</p></div>
        </aside>
    </div>
    <footer class="page-footer"><span>AgriWatch <span class="footer-divider">·</span> Price monitoring prototype</span><span>Sample data only <span class="footer-divider">·</span> Not an official DA publication</span></footer>
@endsection

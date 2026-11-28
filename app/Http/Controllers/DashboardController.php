<?php

namespace App\Http\Controllers;

use App\Models\PriceObservation;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $today = PriceObservation::query()->whereDate('observed_on', Carbon::today());

        $stats = [
            'observations' => (clone $today)->count(),
            'markets' => (clone $today)->distinct('market_name')->count('market_name'),
            'alerts' => (clone $today)
                ->whereNotNull('reference_price')
                ->whereColumn('price', '>', 'reference_price')
                ->count(),
        ];

        $goodsCategories = ['Dry Goods', 'Wet Goods'];
        $goodsCategoryCounts = PriceObservation::query()
            ->whereIn('goods_category', $goodsCategories)
            ->select('goods_category')
            ->selectRaw('COUNT(*) AS observations')
            ->selectRaw('COUNT(DISTINCT commodity) AS commodities')
            ->groupBy('goods_category')
            ->get()
            ->keyBy('goods_category');

        $goodsHighlights = collect($goodsCategories)->map(function (string $goodsCategory) use ($goodsCategoryCounts): array {
            $counts = $goodsCategoryCounts->get($goodsCategory);

            return [
                'category' => $goodsCategory,
                'observations' => (int) ($counts?->observations ?? 0),
                'commodities' => (int) ($counts?->commodities ?? 0),
                'latest' => PriceObservation::query()
                    ->where('goods_category', $goodsCategory)
                    ->latest('observed_on')
                    ->latest('created_at')
                    ->first(),
            ];
        });

        $latestPrices = PriceObservation::query()
            ->latest('observed_on')
            ->latest('created_at')
            ->take(6)
            ->get();

        $alerts = (clone $today)
            ->whereNotNull('reference_price')
            ->whereColumn('price', '>', 'reference_price')
            ->latest('created_at')
            ->take(3)
            ->get();

        $regions = (clone $today)
            ->select('region')
            ->selectRaw('COUNT(*) AS observations')
            ->groupBy('region')
            ->orderByDesc('observations')
            ->take(5)
            ->get();

        $ricePrices = PriceObservation::query()
            ->where('commodity', 'Well-milled Rice')
            ->where('market_type', 'Retail')
            ->where('region', 'NCR')
            ->whereBetween('observed_on', [Carbon::today()->subDays(6), Carbon::today()])
            ->get()
            ->keyBy(fn (PriceObservation $observation): string => $observation->observed_on->toDateString());

        $trend = collect(range(6, 0))->map(function (int $daysAgo) use ($ricePrices): array {
            $date = Carbon::today()->subDays($daysAgo);
            $observation = $ricePrices->get($date->toDateString());

            return [
                'label' => $date->format('M j'),
                'price' => $observation === null ? null : (float) $observation->price,
            ];
        });

        $trendValues = $trend->pluck('price')->filter()->all();
        $minTrend = $trendValues === [] ? 0 : min($trendValues);
        $maxTrend = $trendValues === [] ? 1 : max($trendValues);
        $trend = $trend->map(function (array $day) use ($minTrend, $maxTrend): array {
            $range = max($maxTrend - $minTrend, 1);
            $day['height'] = $day['price'] === null
                ? 0
                : 24 + (($day['price'] - $minTrend) / $range) * 76;

            return $day;
        });

        return view('dashboard', compact('stats', 'goodsHighlights', 'latestPrices', 'alerts', 'regions', 'trend'));
    }
}

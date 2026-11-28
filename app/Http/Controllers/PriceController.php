<?php

namespace App\Http\Controllers;

use App\Models\PriceObservation;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PriceController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'commodity' => ['nullable', 'string', 'max:120'],
            'goods_category' => ['nullable', 'in:Dry Goods,Wet Goods'],
            'region' => ['nullable', 'string', 'max:120'],
            'market_type' => ['nullable', 'in:Farmgate,Wholesale,Retail'],
            'search' => ['nullable', 'string', 'max:120'],
        ]);

        $prices = PriceObservation::query()
            ->when($filters['commodity'] ?? null, fn ($query, $value) => $query->where('commodity', $value))
            ->when($filters['goods_category'] ?? null, fn ($query, $value) => $query->where('goods_category', $value))
            ->when($filters['region'] ?? null, fn ($query, $value) => $query->where('region', $value))
            ->when($filters['market_type'] ?? null, fn ($query, $value) => $query->where('market_type', $value))
            ->when($filters['search'] ?? null, function ($query, $value): void {
                $query->where(function ($query) use ($value): void {
                    $query->where('market_name', 'like', "%{$value}%")
                        ->orWhere('city', 'like', "%{$value}%");
                });
            })
            ->latest('observed_on')
            ->latest('created_at')
            ->paginate(10)
            ->withQueryString();

        $commodities = PriceObservation::query()->distinct()->orderBy('commodity')->pluck('commodity');
        $regions = PriceObservation::query()->distinct()->orderBy('region')->pluck('region');

        return view('prices.index', compact('prices', 'commodities', 'regions', 'filters'));
    }

    public function create(): View
    {
        return view('prices.create', [
            'commodities' => PriceObservation::query()->distinct()->orderBy('commodity')->pluck('commodity'),
            'regions' => PriceObservation::query()->distinct()->orderBy('region')->pluck('region'),
        ]);
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'commodity' => ['required', 'string', 'max:120'],
            'goods_category' => ['required', 'in:Dry Goods,Wet Goods'],
            'market_type' => ['required', 'in:Farmgate,Wholesale,Retail'],
            'market_name' => ['required', 'string', 'max:160'],
            'city' => ['required', 'string', 'max:120'],
            'region' => ['required', 'string', 'max:120'],
            'price' => ['required', 'numeric', 'gt:0', 'max:1000000'],
            'unit' => ['required', 'string', 'max:40'],
            'reference_price' => ['nullable', 'numeric', 'gt:0', 'max:1000000'],
            'reference_label' => ['nullable', 'in:SRP,MSRP'],
            'source' => ['required', 'string', 'max:160'],
            'observed_on' => ['required', 'date', 'before_or_equal:today'],
        ]);

        $observation = PriceObservation::query()->create($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Price observation saved successfully.',
                'id' => $observation->id,
            ], 201);
        }

        return redirect()->route('prices.create')->with('status', 'Price observation saved successfully.');
    }

    public function export(): StreamedResponse
    {
        return Response::streamDownload(function (): void {
            $handle = fopen('php://output', 'w');

            if ($handle === false) {
                throw new \RuntimeException('Unable to open the report output stream.');
            }

            fputcsv($handle, [
                'Observed on',
                'Commodity',
                'Goods category',
                'Market type',
                'Market',
                'City',
                'Region',
                'Price',
                'Unit',
                'Reference price',
                'Reference',
                'Source',
            ], escape: '');

            PriceObservation::query()
                ->orderByDesc('observed_on')
                ->orderBy('commodity')
                ->chunk(500, function ($prices) use ($handle): void {
                    foreach ($prices as $price) {
                        fputcsv($handle, [
                            $price->observed_on->toDateString(),
                            $this->safeCsvText($price->commodity),
                            $this->safeCsvText($price->goods_category ?? 'Unclassified'),
                            $this->safeCsvText($price->market_type),
                            $this->safeCsvText($price->market_name),
                            $this->safeCsvText($price->city),
                            $this->safeCsvText($price->region),
                            $price->price,
                            $this->safeCsvText($price->unit),
                            $price->reference_price,
                            $this->safeCsvText($price->reference_label ?? ''),
                            $this->safeCsvText($price->source),
                        ], escape: '');
                    }
                });

            fclose($handle);
        }, 'da-price-observations.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function safeCsvText(string $value): string
    {
        return preg_match('/^[=+\-@\t\r]/', $value) === 1 ? "'{$value}" : $value;
    }
}

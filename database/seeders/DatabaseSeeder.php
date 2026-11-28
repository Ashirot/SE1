<?php

namespace Database\Seeders;

use App\Models\PriceObservation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        if (PriceObservation::query()->exists()) {
            return;
        }

        $today = Carbon::today();
        $ricePrices = [44.8, 45.0, 45.2, 45.6, 45.4, 46.1, 46.4];

        foreach ($ricePrices as $daysAgo => $price) {
            PriceObservation::query()->create([
                'commodity' => 'Well-milled Rice',
                'goods_category' => 'Dry Goods',
                'market_type' => 'Retail',
                'market_name' => 'Commonwealth Public Market',
                'city' => 'Quezon City',
                'region' => 'NCR',
                'price' => $price,
                'unit' => 'PHP / kg',
                'reference_price' => 45.00,
                'reference_label' => 'SRP',
                'source' => 'Illustrative demo data',
                'observed_on' => $today->copy()->subDays(6 - $daysAgo),
            ]);
        }

        $samples = [
            ['Carabao Mango', 'Wet Goods', 'Retail', 'Farmers Market', 'Quezon City', 'NCR', 184.00, 160.00, 'MSRP'],
            ['Red Onion', 'Wet Goods', 'Wholesale', 'Cabanatuan Trading Post', 'Cabanatuan', 'Central Luzon', 145.00, 150.00, 'SRP'],
            ['Whole Chicken', 'Wet Goods', 'Retail', 'Carbon Public Market', 'Cebu City', 'Central Visayas', 218.00, 220.00, 'SRP'],
            ['Fresh Garlic', 'Wet Goods', 'Wholesale', 'La Trinidad Trading Post', 'La Trinidad', 'CAR', 245.00, 220.00, 'SRP'],
            ['Lakatan Banana', 'Wet Goods', 'Retail', 'Davao Public Market', 'Davao City', 'Davao Region', 92.00, 95.00, 'MSRP'],
            ['Pork Liempo', 'Wet Goods', 'Retail', 'Marikina Public Market', 'Marikina', 'NCR', 388.00, 380.00, 'SRP'],
            ['Carabao Mango', 'Wet Goods', 'Retail', 'Iloilo Central Market', 'Iloilo City', 'Western Visayas', 176.00, 160.00, 'MSRP'],
            ['Red Onion', 'Wet Goods', 'Farmgate', 'Nueva Ecija Growers Cooperative', 'Palayan', 'Central Luzon', 108.00, null, null],
            ['Tomato', 'Wet Goods', 'Retail', 'Baguio City Public Market', 'Baguio City', 'CAR', 128.00, 140.00, 'MSRP'],
            ['Pork Liempo', 'Wet Goods', 'Wholesale', 'Agdao Public Market', 'Davao City', 'Davao Region', 362.00, 380.00, 'SRP'],
            ['Carabao Mango', 'Wet Goods', 'Retail', 'Baguio City Public Market', 'Baguio City', 'CAR', 168.00, 160.00, 'MSRP'],
            ['Fresh Garlic', 'Wet Goods', 'Retail', 'Carbon Public Market', 'Cebu City', 'Central Visayas', 212.00, 220.00, 'SRP'],
        ];

        foreach ($samples as [$commodity, $goodsCategory, $marketType, $market, $city, $region, $price, $reference, $label]) {
            PriceObservation::query()->create([
                'commodity' => $commodity,
                'goods_category' => $goodsCategory,
                'market_type' => $marketType,
                'market_name' => $market,
                'city' => $city,
                'region' => $region,
                'price' => $price,
                'unit' => 'PHP / kg',
                'reference_price' => $reference,
                'reference_label' => $label,
                'source' => 'Illustrative demo data',
                'observed_on' => $today,
            ]);
        }
    }
}

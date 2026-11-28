<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PriceObservation extends Model
{
    protected $fillable = [
        'commodity',
        'goods_category',
        'market_type',
        'market_name',
        'city',
        'region',
        'price',
        'unit',
        'reference_price',
        'reference_label',
        'source',
        'observed_on',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'reference_price' => 'decimal:2',
            'observed_on' => 'date',
        ];
    }

    public function isAboveReference(): bool
    {
        return $this->reference_price !== null
            && (float) $this->price > (float) $this->reference_price;
    }
}

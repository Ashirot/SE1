<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('price_observations', function (Blueprint $table): void {
            $table->string('goods_category', 24)->nullable()->after('commodity');
            $table->index(['goods_category', 'observed_on']);
        });

        DB::table('price_observations')
            ->whereIn('commodity', [
                'Whole Chicken',
                'Pork Liempo',
                'Red Onion',
                'Tomato',
                'Fresh Garlic',
                'Lakatan Banana',
                'Carabao Mango',
            ])
            ->update(['goods_category' => 'Wet Goods']);

        DB::table('price_observations')
            ->where('commodity', 'Well-milled Rice')
            ->update(['goods_category' => 'Dry Goods']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('price_observations', function (Blueprint $table): void {
            $table->dropIndex(['goods_category', 'observed_on']);
            $table->dropColumn('goods_category');
        });
    }
};

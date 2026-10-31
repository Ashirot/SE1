<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('price_observations', function (Blueprint $table): void {
            $table->id();
            $table->string('commodity', 120);
            $table->string('market_type', 24);
            $table->string('market_name', 160);
            $table->string('city', 120);
            $table->string('region', 120);
            $table->decimal('price', 12, 2);
            $table->string('unit', 40)->default('PHP / kg');
            $table->decimal('reference_price', 12, 2)->nullable();
            $table->string('reference_label', 8)->nullable();
            $table->string('source', 160);
            $table->date('observed_on');
            $table->timestamps();

            $table->index(['observed_on', 'region']);
            $table->index(['commodity', 'market_type', 'observed_on']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('price_observations');
    }
};

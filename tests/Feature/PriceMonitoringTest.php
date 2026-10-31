<?php

namespace Tests\Feature;

use App\Models\PriceObservation;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PriceMonitoringTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_displays_reference_alerts_and_illustrative_data_notice(): void
    {
        $this->createObservation([
            'commodity' => 'Carabao Mango',
            'market_type' => 'Retail',
            'market_name' => 'Farmers Market',
            'price' => 184,
            'reference_price' => 160,
            'reference_label' => 'MSRP',
        ]);

        $this->actingAs(User::factory()->create())
            ->get('/')
            ->assertOk()
            ->assertSee('Illustrative demo data')
            ->assertSee('Carabao Mango')
            ->assertSee('REFERENCE PRICE ALERTS');
    }

    public function test_price_register_filters_by_commodity_and_region(): void
    {
        $this->createObservation(['commodity' => 'Tomato', 'region' => 'CAR', 'market_name' => 'Baguio Market']);
        $this->createObservation(['commodity' => 'Red Onion', 'region' => 'NCR', 'market_name' => 'Quezon Market']);

        $this->actingAs(User::factory()->create())
            ->get('/prices?commodity=Tomato&region=CAR')
            ->assertOk()
            ->assertSee('Baguio Market')
            ->assertDontSee('Quezon Market');
    }

    public function test_capture_stores_a_valid_price_observation(): void
    {
        $this->actingAs(User::factory()->create())
            ->postJson('/capture', $this->validObservation())
            ->assertCreated()
            ->assertJsonPath('message', 'Price observation saved successfully.');

        $this->assertDatabaseHas('price_observations', [
            'commodity' => 'Tomato',
            'market_name' => 'Baguio Market',
            'price' => '120.00',
        ]);
    }

    public function test_capture_form_is_available(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/capture')
            ->assertOk()
            ->assertSee('Market observation')
            ->assertSee('Save observation');
    }

    public function test_capture_rejects_an_invalid_price(): void
    {
        $this->actingAs(User::factory()->create())
            ->postJson('/capture', $this->validObservation(['price' => -5]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('price');

        $this->assertDatabaseCount('price_observations', 0);
    }

    public function test_demo_seeder_preserves_existing_price_observations(): void
    {
        $observation = $this->createObservation([
            'market_name' => 'Monitor-submitted market',
            'source' => 'Field monitor',
        ]);

        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('price_observations', [
            'id' => $observation->id,
            'market_name' => 'Monitor-submitted market',
            'source' => 'Field monitor',
        ]);
        $this->assertDatabaseCount('price_observations', 1);
    }

    public function test_csv_export_neutralizes_spreadsheet_formulas(): void
    {
        $this->createObservation(['market_name' => '=HYPERLINK("https://example.test")']);

        $response = $this->actingAs(User::factory()->create())
            ->get('/reports/prices.csv')
            ->assertOk();

        $this->assertStringContainsString("'=HYPERLINK", $response->streamedContent());
    }

    private function createObservation(array $overrides = []): PriceObservation
    {
        return PriceObservation::query()->create(array_merge($this->validObservation(), $overrides));
    }

    private function validObservation(array $overrides = []): array
    {
        return array_merge([
            'commodity' => 'Tomato',
            'market_type' => 'Retail',
            'market_name' => 'Baguio Market',
            'city' => 'Baguio City',
            'region' => 'CAR',
            'price' => 120,
            'unit' => 'PHP / kg',
            'reference_price' => 125,
            'reference_label' => 'MSRP',
            'source' => 'Field monitor',
            'observed_on' => now()->toDateString(),
        ], $overrides);
    }
}

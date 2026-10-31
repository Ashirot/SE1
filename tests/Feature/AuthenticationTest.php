<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitors_are_redirected_to_sign_in_before_opening_the_dashboard(): void
    {
        $this->get('/')->assertRedirect(route('login'));
        $this->get('/prices')->assertRedirect(route('login'));
        $this->get('/capture')->assertRedirect(route('login'));
        $this->get('/reports/prices.csv')->assertRedirect(route('login'));
    }

    public function test_login_and_registration_forms_are_available_to_guests(): void
    {
        $this->get('/login')->assertOk()->assertSee('Sign in to your');
        $this->get('/register')->assertOk()->assertSee('Create your');
    }

    public function test_a_visitor_can_register_and_is_signed_in(): void
    {
        $response = $this->post('/register', [
            'name' => 'Market Monitor',
            'email' => 'monitor@example.com',
            'password' => 'MonitorPass123',
            'password_confirmation' => 'MonitorPass123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'name' => 'Market Monitor',
            'email' => 'monitor@example.com',
        ]);

        $user = User::query()->where('email', 'monitor@example.com')->firstOrFail();
        $this->assertTrue(Hash::check('MonitorPass123', $user->password));
    }

    public function test_registration_rejects_duplicate_accounts_and_weak_passwords(): void
    {
        User::factory()->create(['email' => 'monitor@example.com']);

        $this->post('/register', [
            'name' => 'Another Monitor',
            'email' => 'monitor@example.com',
            'password' => 'password',
            'password_confirmation' => 'different',
        ])->assertSessionHasErrors(['email', 'password']);

        $this->assertDatabaseCount('users', 1);
    }

    public function test_a_registered_user_can_sign_in_and_sign_out(): void
    {
        User::factory()->create([
            'email' => 'monitor@example.com',
            'password' => 'MonitorPass123',
        ]);

        $this->post('/login', [
            'email' => 'MONITOR@example.com',
            'password' => 'MonitorPass123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();

        $this->post('/logout')->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_invalid_credentials_do_not_sign_a_visitor_in(): void
    {
        User::factory()->create([
            'email' => 'monitor@example.com',
            'password' => 'MonitorPass123',
        ]);

        $this->from('/login')
            ->post('/login', [
                'email' => 'monitor@example.com',
                'password' => 'incorrect',
            ])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_successful_login_returns_a_visitor_to_the_originally_requested_page(): void
    {
        User::factory()->create([
            'email' => 'monitor@example.com',
            'password' => 'MonitorPass123',
        ]);

        $this->get('/prices')->assertRedirect(route('login'));

        $this->post('/login', [
            'email' => 'monitor@example.com',
            'password' => 'MonitorPass123',
        ])->assertRedirect('/prices');
    }

    public function test_registration_normalizes_email_addresses(): void
    {
        $this->post('/register', [
            'name' => 'Market Monitor',
            'email' => '  MONITOR@EXAMPLE.COM ',
            'password' => 'MonitorPass123',
            'password_confirmation' => 'MonitorPass123',
        ])->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('users', ['email' => 'monitor@example.com']);
    }
}

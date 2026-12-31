<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_sent_to_login(): void
    {
        foreach (['/products', '/products/create', '/categories', '/products/1/movements'] as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
        $this->post('/products', [])->assertRedirect(route('login'));
    }

    public function test_login_and_logout(): void
    {
        $user = User::factory()->create(['password' => 'segredo123']);

        $this->get(route('login'))->assertOk();
        $this->post(route('login'), ['email' => $user->email, 'password' => 'errada'])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post(route('login'), ['email' => $user->email, 'password' => 'segredo123'])->assertRedirect(route('products.index'));
        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_registration_is_closed_by_default(): void
    {
        config(['auth.allow_registration' => false]);

        $this->get(route('register'))->assertNotFound();
        $this->post(route('register'), [])->assertNotFound();
        $this->get(route('login'))->assertDontSee('Criar conta');
    }

    public function test_register_when_enabled(): void
    {
        config(['auth.allow_registration' => true]);

        $this->get(route('register'))->assertOk();
        $data = ['name' => 'Ana', 'email' => 'ana@example.com', 'password' => 'segredo123'];

        $this->post(route('register'), $data + ['password_confirmation' => 'outra'])->assertSessionHasErrors('password');
        $this->assertDatabaseCount('users', 0);

        $this->post(route('register'), $data + ['password_confirmation' => 'segredo123'])->assertRedirect(route('products.index'));
        $this->assertAuthenticated();
    }
}

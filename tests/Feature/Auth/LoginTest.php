<?php

namespace Tests\Feature\Auth;

use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(): User
    {
        return User::factory()->create([
            'email' => 'jean@example.test',
            'password' => 'Secret123',
        ]);
    }

    public function test_login_page_is_displayed(): void
    {
        $this->get('/login')->assertOk()->assertSee('name="email"', false);
    }

    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = $this->makeUser();

        $this->post('/login', ['email' => 'jean@example.test', 'password' => 'Secret123'])
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_background_login_returns_where_to_go(): void
    {
        $user = $this->makeUser();

        $this->postJson('/login', ['email' => 'jean@example.test', 'password' => 'Secret123'])
            ->assertOk()
            ->assertJson(['redirect' => route('dashboard')]);

        $this->assertAuthenticatedAs($user);
    }

    public function test_background_login_failure_returns_the_errors(): void
    {
        $this->makeUser();

        $this->postJson('/login', ['email' => 'jean@example.test', 'password' => 'Mauvais123'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['email' => 'Email ou mot de passe incorrect.']);

        $this->assertGuest();
    }

    public function test_email_is_case_and_space_insensitive(): void
    {
        $this->makeUser();

        $this->post('/login', ['email' => '  JEAN@Example.test ', 'password' => 'Secret123'])
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
    }

    public function test_wrong_password_and_unknown_email_give_the_same_error(): void
    {
        $this->makeUser();

        $wrongPassword = $this->from('/login')->post('/login', ['email' => 'jean@example.test', 'password' => 'Mauvais123']);
        $wrongPassword->assertRedirect('/login')->assertSessionHasErrors(['email' => 'Email ou mot de passe incorrect.']);

        $unknownEmail = $this->from('/login')->post('/login', ['email' => 'inconnu@example.test', 'password' => 'Mauvais123']);
        $unknownEmail->assertSessionHasErrors(['email' => 'Email ou mot de passe incorrect.']);

        $this->assertGuest();
    }

    public function test_password_is_not_flashed_back_after_failure(): void
    {
        $this->makeUser();

        $this->from('/login')->post('/login', ['email' => 'jean@example.test', 'password' => 'Mauvais123']);

        $this->assertNull(session()->getOldInput('password'));
        $this->assertSame('jean@example.test', session()->getOldInput('email'));
    }

    public function test_login_is_blocked_after_too_many_attempts(): void
    {
        $this->makeUser();

        for ($i = 0; $i < LoginRequest::MAX_ATTEMPTS; $i++) {
            $this->post('/login', ['email' => 'jean@example.test', 'password' => 'Mauvais123']);
        }

        // Même avec le bon mot de passe, la connexion est refusée tant que le blocage dure.
        $this->post('/login', ['email' => 'jean@example.test', 'password' => 'Secret123'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->assertStringContainsString('Trop de tentatives', session('errors')->first('email'));
    }

    public function test_session_id_changes_on_login(): void
    {
        $this->makeUser();
        $this->get('/login');
        $before = session()->getId();

        $this->post('/login', ['email' => 'jean@example.test', 'password' => 'Secret123']);

        $this->assertNotSame($before, session()->getId());
    }

    public function test_user_is_sent_back_to_the_page_they_wanted(): void
    {
        $this->makeUser();

        $this->get('/account')->assertRedirect('/login');

        $this->post('/login', ['email' => 'jean@example.test', 'password' => 'Secret123'])
            ->assertRedirect('/account');
    }

    public function test_authenticated_user_cannot_see_login_page(): void
    {
        $this->actingAs($this->makeUser())->get('/login')->assertRedirect('/dashboard');
    }

    public function test_user_can_logout_and_session_is_invalidated(): void
    {
        $user = $this->makeUser();
        $this->actingAs($user)->get('/dashboard');
        $token = session()->token();

        $this->post('/logout')->assertRedirect(route('home.index'));

        $this->assertGuest();
        $this->assertNotSame($token, session()->token());
    }

    public function test_logout_requires_post(): void
    {
        $this->actingAs($this->makeUser())->get('/logout')->assertStatus(405);
        $this->assertAuthenticated();
    }

    public function test_protected_pages_redirect_guests_to_login(): void
    {
        foreach (['/dashboard', '/account'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
        $this->put('/account')->assertRedirect('/login');
        $this->put('/account/password')->assertRedirect('/login');
    }
}

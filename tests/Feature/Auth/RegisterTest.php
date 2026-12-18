<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    private function validData(array $overrides = []): array
    {
        return array_merge([
            'email' => 'Marie@Example.test',
            'password' => 'Secret123',
            'password_confirmation' => 'Secret123',
            'cgu' => '1',
        ], $overrides);
    }

    public function test_register_page_is_displayed(): void
    {
        $this->get('/register')->assertOk()->assertSee('name="password_confirmation"', false);
    }

    public function test_user_can_register(): void
    {
        $this->post('/register', $this->validData())
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('status');

        $user = User::firstWhere('email', 'marie@example.test');

        $this->assertNotNull($user, 'L\'email doit être enregistré en minuscules.');
        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->cgu_accepted_at);
        $this->assertTrue(Hash::check('Secret123', $user->password));
        $this->assertNotSame('Secret123', $user->password);
    }

    public function test_cgu_must_be_accepted(): void
    {
        $this->post('/register', $this->validData(['cgu' => null]))->assertSessionHasErrors('cgu');
        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
    }

    public function test_password_must_be_confirmed(): void
    {
        $this->post('/register', $this->validData(['password_confirmation' => 'Autre1234']))
            ->assertSessionHasErrors(['password' => 'Les deux mots de passe ne correspondent pas.']);
    }

    /**
     * @dataProvider weakPasswords
     */
    public function test_weak_passwords_are_rejected(string $password): void
    {
        $this->post('/register', $this->validData(['password' => $password, 'password_confirmation' => $password]))
            ->assertSessionHasErrors('password');

        $this->assertDatabaseCount('users', 0);
    }

    public static function weakPasswords(): array
    {
        return [
            'trop court' => ['Abc123'],
            'sans chiffre' => ['Secretsecret'],
            'sans majuscule' => ['secret1234'],
            'sans minuscule' => ['SECRET1234'],
        ];
    }

    public function test_email_must_be_valid_and_unique(): void
    {
        User::factory()->create(['email' => 'marie@example.test']);

        $this->post('/register', $this->validData())
            ->assertSessionHasErrors(['email' => 'Un compte existe déjà avec cette adresse email.']);

        $this->post('/register', $this->validData(['email' => 'pas-un-email']))
            ->assertSessionHasErrors('email');
    }

    public function test_extra_fields_cannot_be_injected(): void
    {
        $this->post('/register', $this->validData([
            'email_verified_at' => '2020-01-01 00:00:00',
            'remember_token' => 'pirate',
        ]));

        $user = User::firstWhere('email', 'marie@example.test');
        $this->assertNull($user->email_verified_at);
        $this->assertNotSame('pirate', $user->remember_token);
    }

    public function test_registration_is_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/register', $this->validData(['email' => "user{$i}@example.test"]));
            $this->post('/logout');
        }

        $this->post('/register', $this->validData(['email' => 'user6@example.test']))->assertStatus(429);
    }

    public function test_authenticated_user_cannot_register_again(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/register', $this->validData())
            ->assertRedirect('/dashboard');

        $this->assertDatabaseMissing('users', ['email' => 'marie@example.test']);
    }
}

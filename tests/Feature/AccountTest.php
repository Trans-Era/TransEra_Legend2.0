<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create([
            'email' => 'paul@example.test',
            'password' => 'Secret123',
        ]);
    }

    public function test_dashboard_shows_the_latest_reservations(): void
    {
        $car = Car::factory()->create();
        Reservation::create(['user_id' => $this->user->id, 'car_id' => $car->id, 'start_date' => '2027-03-10', 'end_date' => '2027-03-14']);

        $this->actingAs($this->user)->get('/dashboard')
            ->assertOk()
            ->assertSee($car->name)
            ->assertSee('10 mars 2027')
            ->assertSee('Aucune avant-dernière réservation trouvée');
    }

    public function test_dashboard_and_account_pages_are_displayed(): void
    {
        $this->actingAs($this->user)->get('/dashboard')->assertOk();
        $this->actingAs($this->user)->get('/account')->assertOk()->assertSee('paul@example.test');
    }

    public function test_profile_can_be_updated(): void
    {
        $this->actingAs($this->user)->put('/account', [
            'name' => '  Paul Martin ',
            'email' => 'PAUL.MARTIN@example.test',
            'adress' => '1 rue de Metz',
            'birth' => '1990-05-12',
        ])->assertRedirect('/account')->assertSessionHas('status');

        $this->user->refresh();
        $this->assertSame('Paul Martin', $this->user->name);
        $this->assertSame('paul.martin@example.test', $this->user->email);
        $this->assertSame('1 rue de Metz', $this->user->adress);
        $this->assertSame('1990-05-12', $this->user->birth);
    }

    public function test_optional_fields_can_be_left_empty(): void
    {
        $this->actingAs($this->user)->put('/account', [
            'name' => '',
            'email' => 'paul@example.test',
            'adress' => '',
            'birth' => '',
        ])->assertSessionHasNoErrors();

        $this->assertNull($this->user->refresh()->birth);
    }

    public function test_email_already_used_by_someone_else_is_rejected(): void
    {
        User::factory()->create(['email' => 'autre@example.test']);

        $this->actingAs($this->user)->put('/account', ['email' => 'autre@example.test'])
            ->assertSessionHasErrors('email');

        $this->assertSame('paul@example.test', $this->user->refresh()->email);
    }

    public function test_keeping_own_email_is_allowed(): void
    {
        $this->actingAs($this->user)->put('/account', ['email' => 'paul@example.test'])
            ->assertSessionHasNoErrors();
    }

    public function test_invalid_birth_dates_are_rejected(): void
    {
        foreach (['pas-une-date', now()->addDay()->toDateString(), '1850-01-01', '12/05/1990'] as $birth) {
            $this->actingAs($this->user)->put('/account', ['email' => 'paul@example.test', 'birth' => $birth])
                ->assertSessionHasErrors('birth');
        }
    }

    public function test_profile_update_cannot_change_password_or_protected_fields(): void
    {
        $this->actingAs($this->user)->put('/account', [
            'email' => 'paul@example.test',
            'password' => 'Pirate123',
            'email_verified_at' => '2020-01-01 00:00:00',
            'id' => 999,
        ]);

        $this->user->refresh();
        $this->assertTrue(Hash::check('Secret123', $this->user->password));
        $this->assertNotSame('2020-01-01', $this->user->email_verified_at->toDateString());
        $this->assertNotSame(999, $this->user->id);
    }

    public function test_changing_email_resets_verification(): void
    {
        $this->assertNotNull($this->user->email_verified_at);

        $this->actingAs($this->user)->put('/account', ['email' => 'nouveau@example.test']);

        $this->assertNull($this->user->refresh()->email_verified_at);
    }

    public function test_password_can_be_changed_with_the_current_password(): void
    {
        $this->actingAs($this->user)->put('/account/password', [
            'current_password' => 'Secret123',
            'password' => 'Nouveau456',
            'password_confirmation' => 'Nouveau456',
        ])->assertRedirect('/account')->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('Nouveau456', $this->user->refresh()->password));
    }

    public function test_password_change_requires_the_correct_current_password(): void
    {
        $this->actingAs($this->user)->put('/account/password', [
            'current_password' => 'Mauvais123',
            'password' => 'Nouveau456',
            'password_confirmation' => 'Nouveau456',
        ])->assertSessionHasErrorsIn('updatePassword', ['current_password' => 'Le mot de passe actuel est incorrect.']);

        $this->assertTrue(Hash::check('Secret123', $this->user->refresh()->password));
    }

    public function test_new_password_must_be_strong_confirmed_and_different(): void
    {
        $cases = [
            ['password' => 'faible', 'password_confirmation' => 'faible'],
            ['password' => 'Nouveau456', 'password_confirmation' => 'Autre4567'],
            ['password' => 'Secret123', 'password_confirmation' => 'Secret123'],
        ];

        foreach ($cases as $case) {
            $this->actingAs($this->user)->put('/account/password', ['current_password' => 'Secret123'] + $case)
                ->assertSessionHasErrorsIn('updatePassword', 'password');
        }
    }

    public function test_password_change_is_rate_limited(): void
    {
        for ($i = 0; $i < 6; $i++) {
            $this->actingAs($this->user)->put('/account/password', ['current_password' => 'Mauvais123']);
        }

        $this->actingAs($this->user)->put('/account/password', ['current_password' => 'Mauvais123'])
            ->assertStatus(429);
    }
}

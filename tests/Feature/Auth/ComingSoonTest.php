<?php

namespace Tests\Feature\Auth;

use Tests\TestCase;

/** Espace client éteint (comme en production) : /login annonce son arrivée. */
class ComingSoonTest extends TestCase
{
    protected function setUp(): void
    {
        putenv('ACCOUNT_ENABLED=false');
        $_ENV['ACCOUNT_ENABLED'] = $_SERVER['ACCOUNT_ENABLED'] = 'false';
        parent::setUp();
    }

    protected function tearDown(): void
    {
        parent::tearDown();
        putenv('ACCOUNT_ENABLED=true');
        $_ENV['ACCOUNT_ENABLED'] = $_SERVER['ACCOUNT_ENABLED'] = 'true';
    }

    public function test_login_shows_the_coming_soon_page_without_any_form(): void
    {
        $this->get('/login')->assertOk()->assertSee('BIENTÔT DISPONIBLE')->assertDontSee('name="password"', false);
    }

    public function test_account_routes_are_closed(): void
    {
        $this->get('/register')->assertRedirect('/login');
        $this->post('/login')->assertStatus(405);
        $this->get('/dashboard')->assertNotFound();
        $this->get('/account')->assertNotFound();
    }
}

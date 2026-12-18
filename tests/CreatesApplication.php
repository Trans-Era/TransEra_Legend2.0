<?php

namespace Tests;

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;

trait CreatesApplication
{
    /**
     * Creates the application.
     */
    public function createApplication(): Application
    {
        $app = require __DIR__.'/../bootstrap/app.php';

        $app->make(Kernel::class)->bootstrap();

        // Garde-fou : RefreshDatabase vide la base. On refuse de tourner
        // ailleurs que sur la base de test dédiée (la base de dev est partagée).
        $database = $app['config']->get('database.connections.'.$app['config']->get('database.default').'.database');
        if ($database !== 'transera_testing') {
            throw new \RuntimeException("Tests interrompus : base \"{$database}\" au lieu de \"transera_testing\".");
        }

        return $app;
    }
}

<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Compte de démonstration pour tester l'espace compte EN LOCAL.
 *
 *   php artisan db:seed --class=DemoUserSeeder
 *
 * Identifiants :
 *   Email        : demo@transera.test
 *   Mot de passe : mJz7GC98YdkrB9
 *
 * Refuse de tourner ailleurs qu'en local. Relancer le seeder remet le mot de passe ci-dessus.
 * Pour supprimer le compte : php artisan tinker --execute="App\Models\User::where('email','demo@transera.test')->delete();"
 */
class DemoUserSeeder extends Seeder
{
    public const EMAIL = 'demo@transera.test';

    public const PASSWORD = 'mJz7GC98YdkrB9';

    public function run(): void
    {
        if (! app()->environment('local')) {
            $this->command?->error('DemoUserSeeder : réservé à l\'environnement local.');

            return;
        }

        $user = User::updateOrCreate(
            ['email' => self::EMAIL],
            [
                'name' => 'Compte Démo',
                'password' => self::PASSWORD,
            ],
        );

        $user->forceFill([
            'email_verified_at' => now(),
            'cgu_accepted_at' => $user->cgu_accepted_at ?? now(),
        ])->save();

        $this->command?->info('Compte démo prêt : '.self::EMAIL.' (mot de passe dans database/seeders/DemoUserSeeder.php)');
    }
}

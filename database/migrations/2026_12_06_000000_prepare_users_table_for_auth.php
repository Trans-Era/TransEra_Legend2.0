<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * - name, birth et adress deviennent facultatifs (remplis plus tard dans "Mon compte").
     * - cgu_accepted_at garde la date d'acceptation des CGU.
     *
     * SQL brut pour MySQL : doctrine/dbal n'est pas installé, donc ->change() n'est pas disponible.
     */
    public function up(): void
    {
        DB::statement('ALTER TABLE users MODIFY name VARCHAR(255) NULL, MODIFY birth VARCHAR(255) NULL, MODIFY adress VARCHAR(255) NULL');

        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('cgu_accepted_at')->nullable()->after('password');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('cgu_accepted_at');
        });

        DB::table('users')->whereNull('name')->update(['name' => '']);
        DB::table('users')->whereNull('birth')->update(['birth' => '']);
        DB::table('users')->whereNull('adress')->update(['adress' => '']);

        DB::statement('ALTER TABLE users MODIFY name VARCHAR(255) NOT NULL, MODIFY birth VARCHAR(255) NOT NULL, MODIFY adress VARCHAR(255) NOT NULL');
    }
};

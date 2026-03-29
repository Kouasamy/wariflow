<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // D'abord les rôles et permissions (base centrale)
        $this->call(RolesAndPermissionsSeeder::class);

        // Créer le Super Administrateur
        $this->call(SuperAdminSeeder::class);

        // Ensuite le tenant de test
        $this->call(CreateTestTenantSeeder::class);
    }
}

<?php

namespace Database\Seeders;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class CreateTestTenantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer un tenant de test
        $tenant = Tenant::create([
            'id' => 'acme',
            'plan' => 'pro',
        ]);

        // Créer le domaine associé
        $tenant->domains()->create([
            'domain' => 'acme.' . config('app.url_base', 'localhost'),
        ]);

        // Créer les données internes du tenant
        $tenant->run(function () {
            // Appeler le seeder standard du tenant
            $this->call(TenantDatabaseSeeder::class);

            // Créer l'utilisateur owner du tenant
            $user = User::create([
                'name' => 'Koné Amadou',
                'email' => 'owner@acme.com',
                'password' => Hash::make('password'),
            ]);
            $user->assignRole('owner');

            // Créer un utilisateur membre de test
            $member = User::create([
                'name' => 'Touré Fatou',
                'email' => 'member@acme.com',
                'password' => Hash::make('password'),
            ]);
            $member->assignRole('member');
        });
    }
}

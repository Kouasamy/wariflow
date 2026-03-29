<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class TenantDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * This seeder runs automatically when a new tenant creates its database.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Permissions métier isolées au tenant
        $permissions = [
            'manage_users', 'view_users',
            'manage_clients', 'view_clients',
            'manage_invoices', 'view_invoices', 'send_invoices',
            'manage_products', 'view_products',
            'manage_quotes', 'view_quotes',
            'manage_payments', 'view_payments',
            'manage_settings',
            'view_reports', 'export_reports',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Création dynamique des rôles du Panel Tenant (Spatie)
        
        // 1. Owner (Propriétaire / SuperAdmin Tenant) : Tout accès
        $owner = Role::firstOrCreate(['name' => 'owner']);
        $owner->givePermissionTo(Permission::all());

        // 2. Admin (Employé de Supervision) : Tout le métier mais peut pas toucher aux Settings Core
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->givePermissionTo([
            'manage_users', 'view_users',
            'manage_clients', 'view_clients',
            'manage_invoices', 'view_invoices', 'send_invoices',
            'manage_products', 'view_products',
            'manage_quotes', 'view_quotes',
            'manage_payments', 'view_payments',
            'view_reports', 'export_reports',
        ]);

        // 3. Member (Opérationnel base)
        $member = Role::firstOrCreate(['name' => 'member']);
        $member->givePermissionTo([
            'view_clients',
            'manage_invoices', 'view_invoices', 'send_invoices',
            'view_products',
            'manage_quotes', 'view_quotes',
            'view_payments',
            'view_reports',
        ]);

        // 4. Viewer (Comptable Externe, Observateur)
        $viewer = Role::firstOrCreate(['name' => 'viewer']);
        $viewer->givePermissionTo([
            'view_clients', 'view_invoices',
            'view_products', 'view_quotes',
            'view_payments', 'view_reports',
        ]);
    }
}

<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Seed the application's roles and permissions.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ─── Permissions ───────────────────────────────────────
        $permissions = [
            // Tenant management (central)
            'manage_tenants',
            'view_tenants',
            'impersonate_users',

            // User management
            'manage_users',
            'view_users',

            // Client management
            'manage_clients',
            'view_clients',

            // Invoice management
            'manage_invoices',
            'view_invoices',
            'send_invoices',

            // Product management
            'manage_products',
            'view_products',

            // Quote management
            'manage_quotes',
            'view_quotes',

            // Payment management
            'manage_payments',
            'view_payments',

            // Settings
            'manage_settings',

            // Reports
            'view_reports',
            'export_reports',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // ─── Rôles ─────────────────────────────────────────────

        // Super Admin — accès total (central + tous les tenants)
        $superAdmin = Role::firstOrCreate(['name' => 'super_admin']);
        $superAdmin->givePermissionTo(Permission::all());

        // Owner — propriétaire du tenant
        $owner = Role::firstOrCreate(['name' => 'owner']);
        $owner->givePermissionTo([
            'manage_users', 'view_users',
            'manage_clients', 'view_clients',
            'manage_invoices', 'view_invoices', 'send_invoices',
            'manage_products', 'view_products',
            'manage_quotes', 'view_quotes',
            'manage_payments', 'view_payments',
            'manage_settings',
            'view_reports', 'export_reports',
        ]);

        // Admin — administrateur du tenant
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

        // Member — collaborateur standard
        $member = Role::firstOrCreate(['name' => 'member']);
        $member->givePermissionTo([
            'view_clients',
            'manage_invoices', 'view_invoices', 'send_invoices',
            'view_products',
            'manage_quotes', 'view_quotes',
            'view_payments',
            'view_reports',
        ]);

        // Viewer — lecture seule
        $viewer = Role::firstOrCreate(['name' => 'viewer']);
        $viewer->givePermissionTo([
            'view_clients',
            'view_invoices',
            'view_products',
            'view_quotes',
            'view_payments',
            'view_reports',
        ]);

        // ─── Super Admin User ──────────────────────────────────
        $superAdminUser = User::firstOrCreate(
            ['email' => 'admin@wariflow.com'],
            [
                'name' => 'Super Admin WariFlow',
                'password' => 'password',
            ]
        );
        $superAdminUser->assignRole('super_admin');
    }
}

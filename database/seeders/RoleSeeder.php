<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            'superadmin' => [
                'dashboard.view',
                'users.view', 'users.create', 'users.edit', 'users.delete',
                'companies.view', 'companies.create', 'companies.edit', 'companies.delete',
                'categories.view', 'categories.create', 'categories.edit', 'categories.delete',
                'products.view', 'products.create', 'products.edit', 'products.delete',
                'suppliers.view', 'suppliers.create', 'suppliers.edit', 'suppliers.delete',
                'customers.view', 'customers.create', 'customers.edit', 'customers.delete',
                'transactions.view', 'transactions.create', 'transactions.edit', 'transactions.delete',
                'reports.view', 'reports.export',
                'logs.view', 'logs.export',
                'backup.create', 'backup.restore',
            ],
            'admin' => [
                'dashboard.view',
                'categories.view', 'categories.create', 'categories.edit',
                'products.view', 'products.create', 'products.edit',
                'suppliers.view', 'suppliers.create', 'suppliers.edit',
                'customers.view', 'customers.create', 'customers.edit',
                'transactions.view', 'transactions.create', 'transactions.edit',
                'reports.view', 'reports.export',
            ]
        ];

        foreach ($roles as $roleName => $permissions) {
            $role = Role::firstOrCreate(['name' => $roleName]);
            
            foreach ($permissions as $permission) {
                $perm = Permission::firstOrCreate(['name' => $permission]);
                $role->givePermissionTo($perm);
            }
        }
    }
}

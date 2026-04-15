<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'dashboard.view',

            'users.view',
            'users.update',
            'users.block',
            'users.assign-role',

            'packages.view',
            'packages.create',
            'packages.update',
            'packages.delete',

            'bookings.view',
            'bookings.create',
            'bookings.update',
            'bookings.cancel',

            'payments.view',
            'payments.update',
            'payments.refund',

            'reviews.view',
            'reviews.moderate',

            'wishlists.view',

            'cms.view',
            'cms.update',

            'reports.view',
            'reports.export',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $managerRole = Role::firstOrCreate(['name' => 'manager']);
        $customerRole = Role::firstOrCreate(['name' => 'customer']);

        $adminRole->syncPermissions(Permission::all());

        $managerRole->syncPermissions([
            'dashboard.view',

            'packages.view',
            'packages.create',
            'packages.update',

            'bookings.view',
            'bookings.update',
            'bookings.cancel',

            'reviews.view',
            'reviews.moderate',

            'payments.view',

            'wishlists.view',
        ]);

        $customerRole->syncPermissions([]);

        $adminUser = User::where('email', 'admin@gmail.com')->first();

        if ($adminUser && ! $adminUser->hasRole('admin')) {
            $adminUser->assignRole('admin');
        }
    }
}
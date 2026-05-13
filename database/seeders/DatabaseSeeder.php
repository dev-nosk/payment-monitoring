<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $perms = ['payments.view', 'payments.create', 'payments.edit', 'payments.delete'];
        foreach ($perms as $p) {
            Permission::firstOrCreate(['name' => $p, 'guard_name' => 'web']);
        }

        $admin   = Role::firstOrCreate(['name' => 'admin',   'guard_name' => 'web']);
        $manager = Role::firstOrCreate(['name' => 'manager', 'guard_name' => 'web']);
        $viewer  = Role::firstOrCreate(['name' => 'viewer',  'guard_name' => 'web']);

        $admin->syncPermissions($perms);
        $manager->syncPermissions(['payments.view', 'payments.create', 'payments.edit']);
        $viewer->syncPermissions(['payments.view']);

        $users = [
            ['Admin User',   'admin@example.com',   'admin'],
            ['Manager User', 'manager@example.com', 'manager'],
            ['Viewer User',  'viewer@example.com',  'viewer'],
        ];
        foreach ($users as [$name, $email, $role]) {
            $u = User::firstOrCreate(
                ['email' => $email],
                ['name' => $name, 'password' => bcrypt('password')]
            );
            $u->syncRoles([$role]);
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // مسح الكاش القديم للصلاحيات
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // إنشاء الصلاحيات
        $permissions = [
            'posts.create',
            'posts.edit',
            'posts.delete',
            'posts.delete.any', // صلاحية خاصة للأدمن لحذف أي منشور
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'sanctum']);
        }

        // إنشاء الأدوار وربط الصلاحيات بها
        $userRole = Role::firstOrCreate(['name' => 'user', 'guard_name' => 'sanctum']);
        $userRole->givePermissionTo(['posts.create', 'posts.edit', 'posts.delete']);

        $editorRole = Role::firstOrCreate(['name' => 'editor', 'guard_name' => 'sanctum']);
        $editorRole->givePermissionTo(['posts.create', 'posts.edit', 'posts.delete']);

        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'sanctum']);
        $adminRole->givePermissionTo(Permission::all());
    }
}

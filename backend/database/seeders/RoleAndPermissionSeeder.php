<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'tenant.manage',
            'resident.view', 'resident.write', 'resident.approve',
            'letter.view', 'letter.request', 'letter.verify', 'letter.approve',
            'finance.view', 'finance.write', 'finance.report',
            'announcement.view', 'announcement.write',
            'event.view', 'event.write',
            'complaint.view', 'complaint.create', 'complaint.manage',
            'security.view', 'security.manage',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $roles = [
            'super_admin' => $permissions,
            'ketua_rw' => [
                'resident.view', 'letter.view', 'finance.view', 'finance.report',
                'announcement.view', 'announcement.write', 'event.view', 'event.write',
                'complaint.view', 'security.view',
            ],
            'ketua_rt' => [
                'resident.view', 'resident.write', 'resident.approve',
                'letter.view', 'letter.verify', 'letter.approve',
                'finance.view', 'finance.report',
                'announcement.view', 'announcement.write',
                'event.view', 'event.write',
                'complaint.view', 'complaint.manage',
                'security.view', 'security.manage',
            ],
            'sekretaris' => [
                'resident.view', 'resident.write', 'resident.approve',
                'letter.view', 'letter.verify',
                'announcement.view', 'announcement.write',
                'event.view', 'event.write',
                'complaint.view',
            ],
            'bendahara' => [
                'resident.view',
                'finance.view', 'finance.write', 'finance.report',
                'announcement.view',
            ],
            'petugas_keamanan' => [
                'resident.view',
                'complaint.view', 'complaint.manage',
                'security.view', 'security.manage',
                'announcement.view',
            ],
            'warga' => [
                'letter.view', 'letter.request',
                'finance.view',
                'announcement.view',
                'event.view',
                'complaint.view', 'complaint.create',
            ],
        ];

        foreach ($roles as $roleName => $rolePermissions) {
            $role = Role::findOrCreate($roleName, 'web');
            $role->syncPermissions($rolePermissions);
        }
    }
}

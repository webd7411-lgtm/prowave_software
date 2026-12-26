<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    public function up(): void
        {
            app()[PermissionRegistrar::class]->forgetCachedPermissions();

            $editPerm = Permission::firstOrCreate(['name' => 'leads.statuses_edit', 'guard_name' => 'web']);
            $deletePerm = Permission::firstOrCreate(['name' => 'leads.statuses_delete', 'guard_name' => 'web']);

            foreach (['Super Admin', 'Administrator'] as $roleName) {
                $role = Role::where('name', $roleName)->first();
                if ($role) {
                    $role->givePermissionTo([$editPerm, $deletePerm]);
                }
            }

            app()[PermissionRegistrar::class]->forgetCachedPermissions();
        }

    public function down(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        Permission::whereIn('name', ['leads.statuses_edit', 'leads.statuses_delete'])->delete();

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
};

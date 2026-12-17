<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RoleAndPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create roles
        $superAdmin = Role::firstOrCreate(['name' => 'Super Admin']);
        $kasir      = Role::firstOrCreate(['name' => 'Kasir']);
        $poliklinik = Role::firstOrCreate(['name' => 'Poliklinik']);
        $farmasi    = Role::firstOrCreate(['name' => 'Farmasi']);
        $pimpinan   = Role::firstOrCreate(['name' => 'Pimpinan']);

        // Assign Super Admin role to all existing users so current users don't lose access
        $users = User::all();
        foreach ($users as $user) {
            if (!$user->hasAnyRole(['Super Admin', 'Kasir', 'Poliklinik', 'Farmasi', 'Pimpinan'])) {
                $user->assignRole($superAdmin);
            }
        }
    }
}

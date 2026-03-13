<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Créer les permissions
        Permission::create(['name' => 'edit articles']);
        Permission::create(['name' => 'delete articles']);

        // 2. Créer les rôles et assigner les permissions
        $adminRole = Role::create(['name' => 'admin']);
        $adminRole->givePermissionTo(Permission::all());

        $userRole = Role::create(['name' => 'user']);

        // 3. Créer l'utilisateur Administrateur par défaut
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@exemple.com',
            'password' => Hash::make('password123'), // Toujours hacher le MDP
        ]);

        $admin->assignRole($adminRole);
    }
}
?>

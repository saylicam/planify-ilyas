<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use App\Models\User;

class UsersRolesSeeder extends Seeder
{
    public function run(): void
    {
        // === Rôles ===
        $admin    = Role::firstOrCreate(['name' => 'Admin',    'guard_name' => 'web']);
        $manager  = Role::firstOrCreate(['name' => 'Manager',  'guard_name' => 'web']);
        $employe  = Role::firstOrCreate(['name' => 'Employe',  'guard_name' => 'web']);
        $etudiant = Role::firstOrCreate(['name' => 'Etudiant', 'guard_name' => 'web']);
        $flexijob = Role::firstOrCreate(['name' => 'Flexijob', 'guard_name' => 'web']);

        // === Utilisateurs démo ===

        // Admin
        User::updateOrCreate(
            ['email' => 'admin@planify.test'],
            ['name' => 'Admin', 'password' => Hash::make('password'), 'email_verified_at' => now()]
        )->syncRoles([$admin]);

        // Manager
        User::updateOrCreate(
            ['email' => 'manager@planify.test'],
            ['name' => 'Manager', 'password' => Hash::make('password'), 'email_verified_at' => now()]
        )->syncRoles([$manager]);

        // Employés
        User::updateOrCreate(
            ['email' => 'alice@planify.test'],
            ['name' => 'Alice Employe', 'password' => Hash::make('password'), 'email_verified_at' => now()]
        )->syncRoles([$employe]);

        User::updateOrCreate(
            ['email' => 'bob@planify.test'],
            ['name' => 'Bob Employe', 'password' => Hash::make('password'), 'email_verified_at' => now()]
        )->syncRoles([$employe]);

        // (Optionnel) exemples si tu veux un user Etudiant / Flexijob de démo :
        /*
        User::updateOrCreate(
            ['email' => 'etudiant@planify.test'],
            ['name' => 'Etudiant Demo', 'password' => Hash::make('password'), 'email_verified_at' => now()]
        )->syncRoles([$etudiant]);

        User::updateOrCreate(
            ['email' => 'flexi@planify.test'],
            ['name' => 'Flexijob Demo', 'password' => Hash::make('password'), 'email_verified_at' => now()]
        )->syncRoles([$flexijob]);
        */
    }
}



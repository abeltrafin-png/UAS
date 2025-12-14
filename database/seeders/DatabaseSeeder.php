<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Menu;
use App\Models\MenuRole;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Nonaktifkan pengecekan foreign key untuk truncate
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Kosongkan tabel-tabel
        User::truncate();
        Menu::truncate();
        MenuRole::truncate();

        // Aktifkan kembali pengecekan foreign key
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Buat user ADMIN
        $adminUser = User::create([
            'name' => 'Admin',
            'email' => 'admin@email.com',
            'password' => Hash::make('password'),
            'role' => 'ADMIN',
        ]);

        // Buat user biasa
        $testUser = User::create([
            'name' => 'User',
            'email' => 'user@email.com',
            'password' => Hash::make('password'),
            'role' => 'USER',
        ]);

        // Data menu (semua sebagai menu utama)
        $menusData = [
            ['name' => 'Users', 'url' => '/users', 'parent_id' => null],
            ['name' => 'Business Units', 'url' => '/business-units', 'parent_id' => null],
            ['name' => 'Customers', 'url' => '/customers', 'parent_id' => null],
            ['name' => 'Menus', 'url' => '/menus', 'parent_id' => null],
            ['name' => 'Menu Roles', 'url' => '/menu-roles', 'parent_id' => null],
        ];

        // Buat menu dan berikan hak akses read ke ADMIN
        foreach ($menusData as $menuData) {
            $menu = Menu::create($menuData);

            MenuRole::create([
                'menu_id' => $menu->id,
                'role' => 'ADMIN',
                'can_create' => true,
                'can_read' => true,
                'can_update' => true,
                'can_delete' => true,
            ]);
        }
    }
}
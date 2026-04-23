<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::create([
            'name'     => 'Admin User',
            'email'    => 'admin@rice.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // Sample rice products
        $products = [
            ['name' => 'Sinandomeng',    'type' => 'Premium',  'price_per_kilo' => 55.00, 'stock_kg' => 500],
            ['name' => 'Jasmine Rice',   'type' => 'Premium',  'price_per_kilo' => 60.00, 'stock_kg' => 300],
            ['name' => 'NFA Rice',       'type' => 'Regular',  'price_per_kilo' => 42.00, 'stock_kg' => 1000],
            ['name' => 'Dinorado',       'type' => 'Organic',  'price_per_kilo' => 75.00, 'stock_kg' => 200],
            ['name' => 'Brown Rice',     'type' => 'Organic',  'price_per_kilo' => 80.00, 'stock_kg' => 150],
            ['name' => 'Milagrosa',      'type' => 'Regular',  'price_per_kilo' => 50.00, 'stock_kg' => 400],
        ];

        foreach ($products as $p) {
            Menu::create(array_merge($p, ['is_available' => true]));
        }
    }
}

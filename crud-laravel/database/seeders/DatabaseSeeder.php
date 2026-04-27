<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Car;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin (id=1)
        $admin = User::create([
            'name'     => 'Admin',
            'email'    => 'admin@sportcar.com',
            'password' => Hash::make('password'),
        ]);

        // User normal
        $user = User::create([
            'name'     => 'Joan',
            'email'    => 'joan@sportcar.com',
            'password' => Hash::make('password'),
        ]);

        // Brands
        $bmw     = Brand::create(['name' => 'BMW']);
        $mercedes = Brand::create(['name' => 'Mercedes']);
        $audi    = Brand::create(['name' => 'Audi']);

        // Tags
        $sport   = Tag::create(['name' => 'Sport']);
        $luxury  = Tag::create(['name' => 'Luxury']);
        $turbo   = Tag::create(['name' => 'Turbo']);
        $electric = Tag::create(['name' => 'Elèctric']);

        // Cars
        $car1 = Car::create([
            'model' => 'M5 Competition', 'power' => 625, 'year' => 2023,
            'price' => 135000, 'brand_id' => $bmw->id, 'user_id' => $admin->id,
        ]);
        $car1->tags()->sync([$sport->id, $turbo->id]);

        $car2 = Car::create([
            'model' => 'E63 AMG', 'power' => 612, 'year' => 2022,
            'price' => 120000, 'brand_id' => $mercedes->id, 'user_id' => $admin->id,
        ]);
        $car2->tags()->sync([$sport->id, $luxury->id]);

        $car3 = Car::create([
            'model' => 'RS6 Avant', 'power' => 600, 'year' => 2023,
            'price' => 130000, 'brand_id' => $audi->id, 'user_id' => $user->id,
        ]);
        $car3->tags()->sync([$turbo->id, $luxury->id]);

        $car4 = Car::create([
            'model' => 'M3 CS', 'power' => 550, 'year' => 2024,
            'price' => 110000, 'brand_id' => $bmw->id, 'user_id' => $user->id,
        ]);
        $car4->tags()->sync([$sport->id]);

        $car5 = Car::create([
            'model' => 'AMG GT 63', 'power' => 639, 'year' => 2024,
            'price' => 180000, 'brand_id' => $mercedes->id, 'user_id' => $admin->id,
        ]);
        $car5->tags()->sync([$luxury->id, $sport->id, $turbo->id]);

        $car6 = Car::create([
            'model' => 'RS3', 'power' => 400, 'year' => 2023,
            'price' => 65000, 'brand_id' => $audi->id, 'user_id' => $user->id,
        ]);
        $car6->tags()->sync([$sport->id, $turbo->id]);
    }
}
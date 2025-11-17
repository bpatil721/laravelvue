<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        $this->call([
            \Modules\Backend\Database\Seeders\BackendDatabaseSeeder::class,
            \Modules\Banner\Database\Seeders\BannerDatabaseSeeder::class,
            \Modules\Category\Database\Seeders\CategoryDatabaseSeeder::class,
            \Modules\Product\Database\Seeders\ProductDatabaseSeeder::class,
            \Modules\Price\Database\Seeders\PriceDatabaseSeeder::class,
        ]);
    }
}

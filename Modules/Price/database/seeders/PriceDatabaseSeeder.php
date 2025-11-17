<?php

namespace Modules\Price\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Price\Models\Price;

class PriceDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call([
            PriceSeeder::class
        ]);
       
    }
}

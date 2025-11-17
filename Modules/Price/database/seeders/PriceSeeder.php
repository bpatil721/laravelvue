<?php

namespace Modules\Price\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Price\Models\Price;
class PriceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data =[
            [
            'product_id'      => 1,
            'regular_price'   => 1500,
             'is_sale' => 1,
            'sale_price'      => 1200,
            'stripe_regular_price_id' => 'price_1',
            'stripe_sale_price_id' => 'price_1',
        ],
        [
            'product_id'      => 2,
            'is_sale' => 0,
            'regular_price'   => 2500,
            'sale_price'      => 2000,
            'stripe_regular_price_id' => 'price_2',
            'stripe_sale_price_id' => 'price_1',

        ],
        [
            'product_id'      => 3,
            'is_sale' => 0,
            'regular_price'   => 3500,
            'sale_price'      => 3000,
            'stripe_regular_price_id' => 'price_3',
            'stripe_sale_price_id' => 'price_1',

        ],
        [
            'product_id'      => 4,
            'is_sale' => 1,
            'regular_price'   => 4500,
            'sale_price'      => 4000,
            'stripe_regular_price_id' => 'price_4',
            'stripe_sale_price_id' => 'price_1',

        ],
        [
            'product_id'      => 5,
            'is_sale' => 0,
            'regular_price'   => 5500,
            'sale_price'      => 5000,
            'stripe_regular_price_id' => 'price_5',
            'stripe_sale_price_id' => 'price_1',

        ]
        ];
        foreach($data as $val){
            Price::create($val);
        }
    }
}

<?php

namespace Modules\Product\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Product\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       $data=[
            [
                'title'=> 'product1',
                'description'=> ' description product1',
                'image' =>'product1757219977.png',
                'stripe_product_id'=>12321,
                'category_id'=>1,
                'total_Sell'=>3,
                'status'=>1,
                'is_featured' =>1
            ],
            [
                'title'=> 'product2',
                'description'=> ' description product2',
                'image' =>'product1757219937.png',
                'stripe_product_id'=>123213,
                'category_id'=>1,
                'total_Sell'=>3,
                'status'=>1,
                'is_featured' =>1
            ],
            [
                'title'=> 'product31',
                'description'=> ' description product3',
                'image' =>'product1757219947.png',
                'stripe_product_id'=>12321,
                'category_id'=>1,
                'total_Sell'=>2,
                'status'=>1,
                    'is_featured' =>0

            ],
            [
                'title'=> 'product4',
                'description'=> ' description product4',
                'image' =>'product1757219969.png',
                'category_id'=>2,
                'stripe_product_id'=>12323,
                'total_Sell'=>1,
                'status'=>1,
                'is_featured' =>0
            ],
            [
                'title'=> 'product5',
                'description'=> ' description product5',
                'image' =>'product1757219968.png',
                'category_id'=>2,
                'stripe_product_id'=>12323,
                'total_Sell'=>1,
                'status'=>1,
                'is_featured' =>0
            ]
        ];
        foreach($data as $val){
            Product::create($val);
        }
    }
}

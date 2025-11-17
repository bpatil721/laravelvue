<?php

namespace Modules\Banner\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Banner\Models\Banner;

class BannerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data=[
            [
                'name'=> 'banner1',
                'image' =>'banner1757178631.png',
                'description'=>'On Selected Laptops & Desktop Or Smartphone',
                'offer'=>'Save Up To A $400',
                'text'=> 'Terms and Condition Apply',
                'status'=>1
            ],
            [
                'name'=> 'banner2',
                'image' =>'banner1757178632.png',
                'description'=>'On Selected Laptops & Desktop Or Smartphone',
                'offer'=>'Save Up To A $400',
                'text'=>'Terms and Condition Apply',
                'status'=>1
            ],
            [
                'name'=> 'banner3',
                'image' =>'banner1757178633.png',
                'description'=>'On Selected Laptops & Desktop Or Smartphone',
                'offer'=>'Save Up To A $400',
                'text'=>'Terms and Condition Apply',
                'status'=>1
            ],           
        ];
        foreach($data as $val){
            Banner::create($val);
        }
    }
}

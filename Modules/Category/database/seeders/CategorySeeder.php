<?php

namespace Modules\Category\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Category\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // $this->call([])
        $data =[
            [
                'name'=>'Category 1',
                'status'=>1
            ],
            [
                'name'=>'Category 2',
                'status'=>1
            ]
        ];
        foreach($data as $val){
            Category::create($val);
        }
    }
}

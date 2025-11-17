<?php

namespace Modules\Backend\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Modules\Backend\App\Models\Admin;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'name' => 'admin',
            'email' => 'a@a.com',
            'password' => Hash::make('123'),
        ];

        Admin::create($data);
    }
}

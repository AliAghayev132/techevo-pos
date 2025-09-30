<?php

namespace Database\Seeders;

use App\Models\CatdirilmaStatusu;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CatdirilmaStatusuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CatdirilmaStatusu::create([
            'name'=>'Çatdı'
        ]);
    }
}

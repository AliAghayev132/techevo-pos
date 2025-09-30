<?php

namespace Database\Seeders;

use App\Models\Problem;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProblemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $problems = [
            [
                'name'=>'Format',
                'user_id'=>1
            ],
            [
                'name'=>'Tozun təmizlənməsi',
                'user_id'=>1
            ],
            [
                'name'=>'Ekranın dəyişdirilməsi',
                'user_id'=>1
            ],
            [
                'name'=>'Anti udar vurmaq',
                'user_id'=>1
            ]
        ];

        foreach ($problems as $problem) {
            Problem::create([
                'name'=>$problem['name'],
                'user_id'=>$problem['user_id']
            ]);
        }
    }
}

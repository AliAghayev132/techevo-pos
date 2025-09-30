<?php

namespace Database\Seeders;

use App\Models\Status;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $statuses = [
            [
                'name'=>'Yeni',
                'user_id'=>1
            ],
            [
                'name'=>'İş gedir',
                'user_id'=>1
            ],
            [
                'name'=>'Təhvil verildi',
                'user_id'=>1
            ]
        ];

        foreach ($statuses as $status) {
            Status::create([
                'name'=>$status['name'],
                'user_id'=>$status['user_id']
            ]);
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\KassaEmeliyyatlari;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KassaEmeliyyatlariSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $actions = [
            [
                'emeliyyat_adi' => 'Satış',
                'input_output' => 1,
                'system_other' => 0
            ],
            [
                'emeliyyat_adi' => 'Xərclər',
                'input_output' => 2,
                'system_other' => 0
            ],
            [
                'emeliyyat_adi' => 'Anbara mal alışı',
                'input_output' => 2,
                'system_other' => 0
            ],
        ];

        foreach ($actions as $action) {
            KassaEmeliyyatlari::create($action);
        }
    }
}

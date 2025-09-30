<?php


namespace App\Traits;


use App\Models\KassaHesabati;

trait HesabatAparan
{
    public static function qeydEt($kassa_emeliyyatlari_id, $helper_relation_id, $amount, $description, $action = 'create')
    {
        if ($action == 'create') {
            KassaHesabati::create([
                'kassa_emeliyyatlari_id' => $kassa_emeliyyatlari_id,
                'helper_relation_id' => $helper_relation_id,
                'amount' => $amount,
                'description' => $description,
                'worker_id' => auth()->id()
            ]);
        } else {
            $check_kassa = KassaHesabati::where('kassa_emeliyyatlari_id', $kassa_emeliyyatlari_id)
                ->where('helper_relation_id', $helper_relation_id)
                ->first();

            if ($check_kassa) {
                $check_kassa->update([
                    'kassa_emeliyyatlari_id' => $kassa_emeliyyatlari_id,
                    'helper_relation_id' => $helper_relation_id,
                    'amount' => $amount,
                    'description' => $description,
                    'worker_id' => auth()->id()
                ]);
            }
        }
    }
}

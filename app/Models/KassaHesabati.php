<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class KassaHesabati extends Model
{
    protected $table = 'kassa_hesabatis';

    protected $guarded = [];

    public function getOperation(): HasOne
    {
        return $this->hasOne(KassaEmeliyyatlari::class, 'id', 'kassa_emeliyyatlari_id');
    }

    public function getAccountWriter(): HasOne
    {
        return $this->hasOne(User::class, 'id', 'worker_id');
    }

    public function getOutSeller(): HasOne
    {
        return $this->hasOne(User::class, 'id', 'helper_relation_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class XaricdenAlis extends Model
{
    protected $table = 'xaricden_alis';

    protected $guarded = [];

    public function getStock(): HasOne
    {
        return $this->hasOne(Stock::class,'id','stok_id');
    }

    public function getStatus(): HasOne
    {
        return $this->hasOne(CatdirilmaStatusu::class,'id','catdirilma_statusus_id');
    }

    public function getQebulEden(): HasOne
    {
        return $this->hasOne(MehsuluAdinaQebulEden::class,'id','mehsulu_adina_qebul_eden_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class BundleStocks extends Model
{
    use HasFactory;

    protected $table = 'bundle_stocks';

    protected $guarded = [];

    public function getStock(): HasOne
    {
        return $this->hasOne(Stock::class, 'id', 'stock_id');
    }
}

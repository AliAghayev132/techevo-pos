<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Sale extends Model
{
    use HasFactory;

    protected $table = 'sales';

    protected $guarded = [];

    public function getStock(): HasOne
    {
        return $this->hasOne(Stock::class, 'id', 'stock_id');
    }

    public function getSerialNumbers(): HasMany
    {
        return $this->hasMany(SerialNumber::class, 'sale_id', 'id');
    }

    public function getWorker(): HasOne
    {
        return $this->hasOne(User::class, 'id', 'user_id');
    }
}

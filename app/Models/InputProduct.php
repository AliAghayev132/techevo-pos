<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class InputProduct extends Model
{
    use HasFactory;

    protected $table = 'input_products';

    protected $guarded = [];

    public function getStock(): HasOne
    {
        return $this->hasOne(Stock::class, 'id', 'stock_id');
    }

    public function getInvoice(): HasOne
    {
        return $this->hasOne(Invoice::class, 'id', 'invoice_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Customer extends Model
{
    use HasFactory;

    protected $table = 'customers';

    protected $guarded = [];

    public function getCustomerOrigins(): HasOne
    {
        return $this->HasOne(CustomerOrigin::class,'id','customer_origin_id');
    }

    public function getPhoneAttribute($value)
    {
        return preg_replace('/(\d{2})(\d{3})(\d{2})(\d{2})/', '$1-$2-$3-$4', $value);
    }
}

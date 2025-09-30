<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Stock extends Model
{
    use HasFactory;

    protected $table = 'stocks';

    protected $guarded = [];

    public function getCategory(): HasOne
    {
        return $this->hasOne(Category::class, 'id', 'category_id');
    }

    public function getInputProducts(): HasMany
    {
        return $this->hasMany(InputProduct::class,'stock_id','id');
    }

}

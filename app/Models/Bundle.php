<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bundle extends Model
{
    use HasFactory;

    protected $table = 'bundles';

    protected $guarded = [];

    public function getParts(): HasMany
    {
        return $this->hasMany(BundleStocks::class,'bundle_id','id');
    }
}

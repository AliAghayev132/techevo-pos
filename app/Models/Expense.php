<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Expense extends Model
{
    protected $table = 'expenses';

    protected $guarded = [];

    public function getExpenseType(): HasOne
    {
        return $this->hasOne(ExpenseType::class,'id','expense_type_id');
    }
}

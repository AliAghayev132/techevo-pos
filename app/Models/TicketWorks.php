<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class TicketWorks extends Model
{
    use HasFactory;

    protected $table = 'ticket_works';

    protected $guarded = [];

    public function getProblem(): HasOne
    {
        return $this->hasOne(Problem::class, 'id', 'problem_id');
    }
}

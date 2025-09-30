<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;

class Ticket extends Model
{
    use HasFactory;

    protected $table = 'tickets';
    protected $guarded = [];

    public function getWorker(): HasOne
    {
        return $this->hasOne(User::class,'id','worker_id');
    }

    public function getCustomer(): HasOne
    {
        return $this->hasOne(Customer::class,'id','customer_id');
    }

    public function getCustomerOrigin(): HasOneThrough
    {
        return $this->HasOneThrough(CustomerOrigin::class, Customer::class, 'id', 'id', 'customer_id', 'customer_origin_id');
    }

    public function getProblem(): HasOne
    {
        return $this->hasOne(Problem::class,'id','problem_id');
    }

    public function getStatus(): HasOne
    {
        return $this->hasOne(Status::class,'id','status_id');
    }

    public function getWorks(): HasMany
    {
        return $this->hasMany(TicketWorks::class,'ticket_id','id');
    }
}

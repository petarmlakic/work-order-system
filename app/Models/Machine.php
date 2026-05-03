<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Machine extends Model
{
    protected $fillable = [
        'name',
        'location',
        'type',
        'status',
    ];

    public function workOrders()
    {
        return $this->hasMany(WorkOrder::class);
    }
}
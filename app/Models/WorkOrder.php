<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkOrder extends Model
{
    protected $fillable = [
        'product_name',
        'quantity',
        'start_date',
        'end_date',
        'status',
        'description',
        'machine_id',
        'user_id',
    ];

    public function machine()
    {
        return $this->belongsTo(Machine::class);
    }
}
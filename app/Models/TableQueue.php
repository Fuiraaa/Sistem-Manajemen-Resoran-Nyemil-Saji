<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TableQueue extends Model
{
    protected $fillable = [
        'customer_name',
        'phone',
        'party_size',
        'position',
        'status',
        'table_id',
    ];
}

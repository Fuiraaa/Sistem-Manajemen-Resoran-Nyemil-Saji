<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Table extends Model
{
    use HasFactory;

    protected $fillable = [
        'number',
        'capacity',
        'status'
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function tableQueues(): HasMany
    {
        return $this->hasMany(TableQueue::class);
    }
}

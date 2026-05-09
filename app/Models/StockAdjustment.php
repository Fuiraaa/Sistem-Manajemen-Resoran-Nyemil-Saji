<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockAdjustment extends Model
{
    protected $fillable = [
        'menu_id',
        'quantity',
        'type',
        'reason',
        'adjusted_by',
    ];

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

    public function adjuster()
    {
        return $this->belongsTo(User::class, 'adjusted_by');
    }
}

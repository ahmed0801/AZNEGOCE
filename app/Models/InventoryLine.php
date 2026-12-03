<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryLine extends Model
{
    protected $guarded = [];
    protected $casts = ['counted_at' => 'datetime'];

    public function inventory() { return $this->belongsTo(Inventory::class); }
    public function item() { return $this->belongsTo(Item::class); }
}

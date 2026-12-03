<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    protected $guarded = [];
    protected $casts = ['uncounted_to_zero' => 'boolean', 'validated_at' => 'datetime'];

    const STATUS = ['en_cours' => 'En cours', 'valide' => 'Validé', 'annule' => 'Annulé'];

    public function store() { return $this->belongsTo(Store::class); }
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
    public function lines() { return $this->hasMany(InventoryLine::class); }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortalPayment extends Model
{
    protected $guarded = ['id'];
    protected $casts = ['amount' => 'float', 'paid_at' => 'datetime'];

    const LABELS = ['pending' => 'En attente', 'paid' => 'Payé', 'paid_review' => 'Payé · à vérifier', 'expired' => 'Expiré', 'failed' => 'Échoué'];

    public function customer() { return $this->belongsTo(Customer::class); }
    public function getStatusLabelAttribute() { return self::LABELS[$this->status] ?? $this->status; }
    public function itemsArray() { $a = json_decode((string) $this->items, true); return is_array($a) ? $a : []; }
}

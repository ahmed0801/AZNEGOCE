<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortalReturnRequest extends Model
{
    protected $guarded = ['id'];
    protected $casts = ['decided_at' => 'datetime'];

    const LABELS = ['new' => 'Envoyée', 'accepted' => 'Acceptée', 'refused' => 'Refusée', 'done' => 'Retour enregistré', 'cancelled' => 'Annulée'];
    const REASONS = ['defect' => 'Pièce défectueuse', 'wrong_part' => 'Pièce non conforme / ne convient pas', 'damaged' => 'Colis ou pièce endommagés', 'order_error' => 'Erreur de commande', 'other' => 'Autre motif'];

    public function lines() { return $this->hasMany(PortalReturnRequestLine::class, 'request_id'); }
    public function files() { return $this->hasMany(PortalReturnRequestFile::class, 'request_id')->orderBy('id'); }
    public function customer() { return $this->belongsTo(Customer::class); }
    public function user() { return $this->belongsTo(B2bUser::class, 'b2b_user_id'); }
    public function deliveryNote() { return $this->belongsTo(DeliveryNote::class); }
    public function getStatusLabelAttribute() { return self::LABELS[$this->status] ?? $this->status; }
    public function getReasonLabelAttribute() { return self::REASONS[$this->reason] ?? $this->reason; }
}

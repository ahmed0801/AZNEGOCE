<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortalReturnRequestLine extends Model
{
    protected $guarded = ['id'];
    public $timestamps = false;
    protected $casts = ['qty' => 'float', 'unit_price_ht' => 'float'];
}

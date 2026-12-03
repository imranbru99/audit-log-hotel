<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLogHotelParty extends Model
{
    protected $table = 'b0586_party';

    protected $fillable = ['guest_name', 'folio_no', 'nights', 'location_name', 'handler_name', 'window_end'];

    protected $casts = ['window_end' => 'datetime'];
}

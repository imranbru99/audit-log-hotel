<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLogHotelRecord extends Model
{
    protected $table = 'b0586_record';

    protected $fillable = ['folio_no', 'room_code', 'checked_in', 'location_name', 'condition_note', 'sequence_no'];

    protected $casts = ['checked_in' => 'boolean'];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLogHotelCrew extends Model
{
    protected $table = 'b0586_crew';

    protected $fillable = ['crew_name', 'phone_no', 'hired_on', 'crew_note', 'emergency_name', 'language_name'];

    protected $casts = ['hired_on' => 'date'];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLogHotelDiary extends Model
{
    protected $table = 'b0586_diary';

    protected $fillable = ['entry_title', 'follow_up_on', 'closed_flag', 'witness_name', 'attachment_ref', 'public_flag'];

    protected $casts = ['follow_up_on' => 'date', 'closed_flag' => 'boolean', 'public_flag' => 'boolean'];
}

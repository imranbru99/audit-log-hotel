<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLogHotelCash extends Model
{
    protected $table = 'b0586_cash';

    protected $fillable = ['money_title', 'due_on', 'chase_on', 'receipt_sent', 'late_fee', 'approved_flag'];

    protected $casts = ['due_on' => 'date', 'chase_on' => 'date', 'receipt_sent' => 'boolean', 'late_fee' => 'decimal:2', 'approved_flag' => 'boolean'];
}

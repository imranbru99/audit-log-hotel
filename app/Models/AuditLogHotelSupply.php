<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLogHotelSupply extends Model
{
    protected $table = 'b0586_supply';

    protected $fillable = ['supplier_name', 'last_cost', 'preferred', 'quality_ok', 'warehouse_name', 'supply_note'];

    protected $casts = ['last_cost' => 'decimal:2', 'preferred' => 'boolean', 'quality_ok' => 'boolean'];
}

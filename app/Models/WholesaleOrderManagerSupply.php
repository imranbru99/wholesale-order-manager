<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleOrderManagerSupply extends Model
{
    protected $table = 'b0781_supply';

    protected $fillable = ['sku_code', 'last_cost', 'contact_name', 'contract_until', 'quality_ok', 'supply_note'];

    protected $casts = ['last_cost' => 'decimal:2', 'contract_until' => 'date', 'quality_ok' => 'boolean'];
}

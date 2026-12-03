<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleOrderManagerParty extends Model
{
    protected $table = 'b0781_party';

    protected $fillable = ['account_name', 'contact_name', 'priority_band', 'money_amount', 'window_end', 'sequence_no'];

    protected $casts = ['money_amount' => 'decimal:2', 'window_end' => 'datetime'];
}

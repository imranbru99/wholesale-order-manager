<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleOrderManagerRecord extends Model
{
    protected $table = 'b0781_record';

    protected $fillable = ['order_no', 'account_name', 'priority_band', 'location_name', 'window_start', 'renewal_on'];

    protected $casts = ['window_start' => 'datetime', 'renewal_on' => 'date'];
}

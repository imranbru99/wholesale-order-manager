<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleOrderManagerDiary extends Model
{
    protected $table = 'b0781_diary';

    protected $fillable = ['next_step', 'happened_at', 'follow_up_on', 'closed_flag', 'minutes_spent', 'public_flag'];

    protected $casts = ['happened_at' => 'datetime', 'follow_up_on' => 'date', 'closed_flag' => 'boolean', 'public_flag' => 'boolean'];
}

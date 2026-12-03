<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleOrderManagerCrew extends Model
{
    protected $table = 'b0781_crew';

    protected $fillable = ['phone_no', 'hours_week', 'active_crew', 'crew_note', 'emergency_name', 'shift_name'];

    protected $casts = ['active_crew' => 'boolean'];
}

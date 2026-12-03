<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientPortalTransportCrew extends Model
{
    protected $table = 'b0473_crew';

    protected $fillable = ['crew_name', 'role_title', 'hourly_rate', 'hours_week', 'review_on', 'crew_note'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'review_on' => 'date'];
}

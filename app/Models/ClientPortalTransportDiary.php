<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientPortalTransportDiary extends Model
{
    protected $table = 'b0473_diary';

    protected $fillable = ['entry_title', 'happened_on', 'follow_up_on', 'closed_flag', 'entry_body', 'severity'];

    protected $casts = ['happened_on' => 'date', 'follow_up_on' => 'date', 'closed_flag' => 'boolean'];
}

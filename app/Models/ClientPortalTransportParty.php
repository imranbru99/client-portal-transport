<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientPortalTransportParty extends Model
{
    protected $table = 'b0473_party';

    protected $fillable = ['account_name', 'contact_name', 'credit_ok', 'opened_on', 'due_on', 'window_start'];

    protected $casts = ['credit_ok' => 'boolean', 'opened_on' => 'date', 'due_on' => 'date', 'window_start' => 'datetime'];
}

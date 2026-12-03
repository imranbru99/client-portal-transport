<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientPortalTransportRecord extends Model
{
    protected $table = 'b0473_record';

    protected $fillable = ['unit_code', 'plate_no', 'delivered', 'owner_name', 'due_on', 'external_ref'];

    protected $casts = ['delivered' => 'boolean', 'due_on' => 'date'];
}

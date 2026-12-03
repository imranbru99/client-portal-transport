<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientPortalTransportSupply extends Model
{
    protected $table = 'b0473_supply';

    protected $fillable = ['supplier_name', 'item_name', 'last_cost', 'lead_days', 'contract_until', 'currency_code'];

    protected $casts = ['last_cost' => 'decimal:2', 'contract_until' => 'date'];
}

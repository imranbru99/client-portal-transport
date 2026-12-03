<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientPortalTransportCash extends Model
{
    protected $table = 'b0473_cash';

    protected $fillable = ['money_title', 'payer_name', 'issued_on', 'receipt_sent', 'currency_code', 'money_note'];

    protected $casts = ['issued_on' => 'date', 'receipt_sent' => 'boolean'];
}

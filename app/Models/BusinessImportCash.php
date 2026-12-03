<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessImportCash extends Model
{
    protected $table = 'b0975_cash';

    protected $fillable = ['money_title', 'payer_name', 'paid_amount', 'method_name', 'chase_on', 'receipt_sent'];

    protected $casts = ['paid_amount' => 'decimal:2', 'chase_on' => 'date', 'receipt_sent' => 'boolean'];
}

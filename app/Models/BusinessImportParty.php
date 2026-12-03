<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessImportParty extends Model
{
    protected $table = 'b0975_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'quantity_count', 'money_amount', 'window_start'];

    protected $casts = ['money_amount' => 'decimal:2', 'window_start' => 'datetime'];
}

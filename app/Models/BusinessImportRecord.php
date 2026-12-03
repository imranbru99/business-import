<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessImportRecord extends Model
{
    protected $table = 'b0975_record';

    protected $fillable = ['job_title', 'booked_for', 'due_on', 'owner_name', 'handler_name', 'tax_amount'];

    protected $casts = ['booked_for' => 'datetime', 'due_on' => 'date', 'tax_amount' => 'decimal:2'];
}

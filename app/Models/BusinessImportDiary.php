<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessImportDiary extends Model
{
    protected $table = 'b0975_diary';

    protected $fillable = ['entry_title', 'happened_at', 'owner_name', 'witness_name', 'cost_impact', 'diary_note'];

    protected $casts = ['happened_at' => 'datetime', 'cost_impact' => 'decimal:2'];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessImportSupply extends Model
{
    protected $table = 'b0975_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'pack_qty', 'lead_days', 'preferred', 'min_order'];

    protected $casts = ['preferred' => 'boolean'];
}

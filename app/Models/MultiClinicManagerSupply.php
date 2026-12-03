<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiClinicManagerSupply extends Model
{
    protected $table = 'b0299_supply';

    protected $fillable = ['sku_code', 'last_cost', 'lead_days', 'min_order', 'quality_ok', 'warehouse_name'];

    protected $casts = ['last_cost' => 'decimal:2', 'quality_ok' => 'boolean'];
}

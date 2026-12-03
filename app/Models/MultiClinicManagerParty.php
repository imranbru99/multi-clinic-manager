<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiClinicManagerParty extends Model
{
    protected $table = 'b0299_party';

    protected $fillable = ['patient_name', 'chart_no', 'visit_count', 'balance_due', 'credit_ok', 'window_end'];

    protected $casts = ['balance_due' => 'decimal:2', 'credit_ok' => 'boolean', 'window_end' => 'datetime'];
}

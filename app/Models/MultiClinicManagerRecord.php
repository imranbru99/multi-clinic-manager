<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiClinicManagerRecord extends Model
{
    protected $table = 'b0299_record';

    protected $fillable = ['chart_no', 'clinician_name', 'fee_amount', 'reference_code', 'money_amount', 'external_ref'];

    protected $casts = ['fee_amount' => 'decimal:2', 'money_amount' => 'decimal:2'];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiClinicManagerCash extends Model
{
    protected $table = 'b0299_cash';

    protected $fillable = ['currency_code', 'money_note', 'issued_on', 'due_on', 'paid_amount', 'money_state'];

    protected $casts = ['issued_on' => 'date', 'due_on' => 'date', 'paid_amount' => 'decimal:2'];
}

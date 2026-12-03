<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiClinicManagerDiary extends Model
{
    protected $table = 'b0299_diary';

    protected $fillable = ['location_name', 'entry_body', 'severity', 'cost_impact', 'diary_note', 'happened_at'];

    protected $casts = ['cost_impact' => 'decimal:2', 'happened_at' => 'datetime'];
}

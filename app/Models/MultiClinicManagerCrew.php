<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiClinicManagerCrew extends Model
{
    protected $table = 'b0299_crew';

    protected $fillable = ['station_name', 'overtime_ok', 'crew_note', 'language_name', 'shift_name', 'hourly_rate'];

    protected $casts = ['overtime_ok' => 'boolean', 'hourly_rate' => 'decimal:2'];
}

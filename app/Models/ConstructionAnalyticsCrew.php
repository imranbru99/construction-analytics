<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConstructionAnalyticsCrew extends Model
{
    protected $table = 'b0245_crew';

    protected $fillable = ['role_title', 'phone_no', 'overtime_ok', 'crew_note', 'emergency_name', 'language_name'];

    protected $casts = ['overtime_ok' => 'boolean'];
}

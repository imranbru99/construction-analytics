<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConstructionAnalyticsRecord extends Model
{
    protected $table = 'b0245_record';

    protected $fillable = ['job_code', 'site_name', 'percent_done', 'money_amount', 'approved_flag', 'sequence_no'];

    protected $casts = ['money_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}

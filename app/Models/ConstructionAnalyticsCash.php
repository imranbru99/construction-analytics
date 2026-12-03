<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConstructionAnalyticsCash extends Model
{
    protected $table = 'b0245_cash';

    protected $fillable = ['payer_name', 'net_amount', 'paid_amount', 'receipt_sent', 'late_fee', 'approved_flag'];

    protected $casts = ['net_amount' => 'decimal:2', 'paid_amount' => 'decimal:2', 'receipt_sent' => 'boolean', 'late_fee' => 'decimal:2', 'approved_flag' => 'boolean'];
}

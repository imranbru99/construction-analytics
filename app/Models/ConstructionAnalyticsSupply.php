<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConstructionAnalyticsSupply extends Model
{
    protected $table = 'b0245_supply';

    protected $fillable = ['item_name', 'lead_days', 'preferred', 'contract_until', 'tax_number', 'currency_code'];

    protected $casts = ['preferred' => 'boolean', 'contract_until' => 'date'];
}

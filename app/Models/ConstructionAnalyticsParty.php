<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConstructionAnalyticsParty extends Model
{
    protected $table = 'b0245_party';

    protected $fillable = ['account_name', 'contact_name', 'city_name', 'tax_amount', 'external_ref', 'condition_note'];

    protected $casts = ['tax_amount' => 'decimal:2'];
}

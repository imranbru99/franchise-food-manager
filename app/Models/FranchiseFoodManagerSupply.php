<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FranchiseFoodManagerSupply extends Model
{
    protected $table = 'b0126_supply';

    protected $fillable = ['supplier_name', 'lead_days', 'preferred', 'min_order', 'contract_until', 'tax_number'];

    protected $casts = ['preferred' => 'boolean', 'contract_until' => 'date'];
}

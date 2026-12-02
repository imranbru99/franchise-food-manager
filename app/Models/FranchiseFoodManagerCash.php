<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FranchiseFoodManagerCash extends Model
{
    protected $table = 'b0126_cash';

    protected $fillable = ['money_title', 'net_amount', 'paid_amount', 'reference_code', 'receipt_sent', 'approved_flag'];

    protected $casts = ['net_amount' => 'decimal:2', 'paid_amount' => 'decimal:2', 'receipt_sent' => 'boolean', 'approved_flag' => 'boolean'];
}

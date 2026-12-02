<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FranchiseFoodManagerRecord extends Model
{
    protected $table = 'b0126_record';

    protected $fillable = ['ticket_no', 'table_code', 'cover_count', 'money_amount', 'external_ref', 'condition_note'];

    protected $casts = ['money_amount' => 'decimal:2'];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FranchiseFoodManagerParty extends Model
{
    protected $table = 'b0126_party';

    protected $fillable = ['guest_name', 'favourite_dish', 'cover_count', 'account_name', 'open_balance', 'credit_ok'];

    protected $casts = ['open_balance' => 'decimal:2', 'credit_ok' => 'boolean'];
}

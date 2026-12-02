<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FranchiseFoodManagerDiary extends Model
{
    protected $table = 'b0126_diary';

    protected $fillable = ['entry_title', 'closed_flag', 'entry_body', 'witness_name', 'minutes_spent', 'diary_note'];

    protected $casts = ['closed_flag' => 'boolean'];
}

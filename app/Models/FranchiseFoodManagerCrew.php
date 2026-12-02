<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FranchiseFoodManagerCrew extends Model
{
    protected $table = 'b0126_crew';

    protected $fillable = ['crew_name', 'phone_no', 'skill_name', 'overtime_ok', 'badge_code', 'language_name'];

    protected $casts = ['overtime_ok' => 'boolean'];
}

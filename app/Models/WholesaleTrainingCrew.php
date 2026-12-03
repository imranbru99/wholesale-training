<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleTrainingCrew extends Model
{
    protected $table = 'b0822_crew';

    protected $fillable = ['phone_no', 'hired_on', 'active_crew', 'review_on', 'badge_code', 'hourly_rate'];

    protected $casts = ['hired_on' => 'date', 'active_crew' => 'boolean', 'review_on' => 'date', 'hourly_rate' => 'decimal:2'];
}

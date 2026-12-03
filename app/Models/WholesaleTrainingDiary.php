<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleTrainingDiary extends Model
{
    protected $table = 'b0822_diary';

    protected $fillable = ['owner_name', 'location_name', 'witness_name', 'cost_impact', 'public_flag', 'diary_note'];

    protected $casts = ['cost_impact' => 'decimal:2', 'public_flag' => 'boolean'];
}

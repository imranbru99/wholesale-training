<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleTrainingParty extends Model
{
    protected $table = 'b0822_party';

    protected $fillable = ['account_name', 'contact_name', 'location_name', 'handler_name', 'tax_amount', 'approved_flag'];

    protected $casts = ['tax_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}

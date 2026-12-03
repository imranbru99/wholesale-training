<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleTrainingRecord extends Model
{
    protected $table = 'b0822_record';

    protected $fillable = ['order_no', 'account_name', 'location_name', 'quantity_count', 'money_amount', 'renewal_on'];

    protected $casts = ['money_amount' => 'decimal:2', 'renewal_on' => 'date'];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleTrainingCash extends Model
{
    protected $table = 'b0822_cash';

    protected $fillable = ['reference_code', 'receipt_sent', 'currency_code', 'late_fee', 'issued_on', 'method_name'];

    protected $casts = ['receipt_sent' => 'boolean', 'late_fee' => 'decimal:2', 'issued_on' => 'date'];
}

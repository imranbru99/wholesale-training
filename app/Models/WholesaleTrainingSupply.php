<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleTrainingSupply extends Model
{
    protected $table = 'b0822_supply';

    protected $fillable = ['tax_number', 'pack_qty', 'last_cost', 'next_delivery', 'min_order', 'supply_note'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date'];
}

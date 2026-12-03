<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingTrackerEducationSupply extends Model
{
    protected $table = 'b0361_supply';

    protected $fillable = ['warehouse_name', 'supply_note', 'pack_qty', 'lead_days', 'next_delivery', 'preferred'];

    protected $casts = ['next_delivery' => 'date', 'preferred' => 'boolean'];
}

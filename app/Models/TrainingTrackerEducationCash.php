<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingTrackerEducationCash extends Model
{
    protected $table = 'b0361_cash';

    protected $fillable = ['reference_code', 'receipt_sent', 'currency_code', 'due_on', 'net_amount', 'tax_amount'];

    protected $casts = ['receipt_sent' => 'boolean', 'due_on' => 'date', 'net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2'];
}

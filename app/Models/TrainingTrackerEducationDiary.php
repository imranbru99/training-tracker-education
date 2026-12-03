<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingTrackerEducationDiary extends Model
{
    protected $table = 'b0361_diary';

    protected $fillable = ['owner_name', 'follow_up_on', 'severity', 'witness_name', 'public_flag', 'diary_note'];

    protected $casts = ['follow_up_on' => 'date', 'public_flag' => 'boolean'];
}

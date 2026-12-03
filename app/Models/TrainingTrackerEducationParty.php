<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingTrackerEducationParty extends Model
{
    protected $table = 'b0361_party';

    protected $fillable = ['learner_name', 'guardian_name', 'attendance_pct', 'enrolled_on', 'channel_name', 'location_name'];

    protected $casts = ['enrolled_on' => 'date'];
}

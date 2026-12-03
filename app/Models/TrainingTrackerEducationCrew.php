<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingTrackerEducationCrew extends Model
{
    protected $table = 'b0361_crew';

    protected $fillable = ['phone_no', 'active_crew', 'station_name', 'badge_code', 'language_name', 'hourly_rate'];

    protected $casts = ['active_crew' => 'boolean', 'hourly_rate' => 'decimal:2'];
}

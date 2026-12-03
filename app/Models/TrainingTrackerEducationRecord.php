<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingTrackerEducationRecord extends Model
{
    protected $table = 'b0361_record';

    protected $fillable = ['student_code', 'course_name', 'session_on', 'present_flag', 'reference_code', 'location_name'];

    protected $casts = ['session_on' => 'date', 'present_flag' => 'boolean'];
}

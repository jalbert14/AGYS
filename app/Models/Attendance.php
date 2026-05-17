<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = [
        'meeting_id', 'participant_name', 'participant_role', 'attended'
    ];

    public function meeting()
    {
        return $this->belongsTo(Meeting::class);
    }
}

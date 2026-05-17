<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'name', 'type', 'description', 'start_date', 'end_date', 'status', 'phase_id', 'user_id', 'tags'
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function phase() { return $this->belongsTo(Phase::class); }
    public function documents() { return $this->hasMany(Document::class); }
    public function meetings() { return $this->hasMany(Meeting::class); }
    public function tasks() { return $this->hasMany(Task::class); }
    public function issues() { return $this->hasMany(Issue::class); }
    public function activityLogs() { return $this->hasMany(ActivityLog::class); }
    public function notes() { return $this->hasMany(Note::class); }
}

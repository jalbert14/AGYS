<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Issue extends Model
{
    protected $fillable = ['project_id', 'reported_by', 'assigned_to', 'title', 'description', 'type', 'priority', 'severity', 'status'];
    public function project() { return $this->belongsTo(Project::class); }
    public function reporter() { return $this->belongsTo(User::class, 'reported_by'); }
    public function assignee() { return $this->belongsTo(User::class, 'assigned_to'); }
}

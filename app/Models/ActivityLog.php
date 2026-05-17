<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $fillable = ['project_id', 'user_id', 'action', 'description', 'icon'];
    public function project() { return $this->belongsTo(Project::class); }
    public function user() { return $this->belongsTo(User::class); }

    public static function log($projectId, $action, $description, $icon = '📝')
    {
        return self::create([
            'project_id' => $projectId,
            'user_id' => auth()->id(),
            'action' => $action,
            'description' => $description,
            'icon' => $icon,
        ]);
    }
}

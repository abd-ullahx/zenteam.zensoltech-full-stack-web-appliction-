<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectAttachment extends Model
{
    protected $fillable = [
        'project_id',
        'message_id',
        'user_id',
        'uploaded_by',
        'filename',
        'original_filename',
        'file_path',
        'file_size',
        'mime_type',
        'description'
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function uploadedBy()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function message()
    {
        return $this->belongsTo(ProjectUpdate::class, 'message_id');
    }
}

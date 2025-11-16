<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'department',
        'status',
        'last_update',
        'created_by',
    ];

    protected $casts = [
        'last_update' => 'datetime',
    ];


    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function comments()
    {
        return $this->hasMany(ProjectComment::class);
    }

    public function notifications()
    {
        return $this->hasMany(ProjectNotification::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Note extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'folder_id',
        'title',
        'content',
        'is_pinned',
        'is_favorite',
        'is_archived',
    ];

    protected $casts = [
        'is_pinned'    => 'boolean',
        'is_favorite'  => 'boolean',
        'is_archived'  => 'boolean',
        'deleted_at'   => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function folder()
    {
        return $this->belongsTo(Folder::class);
    }

    /**
     * Scope: only active (not archived, not trashed) notes
     */
    public function scopeActive($query)
    {
        return $query->where('is_archived', false);
    }
}

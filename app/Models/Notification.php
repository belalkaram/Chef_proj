<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'title',
        'message',
        'data',
        'is_read',
        'read_at',
    ];

    protected $casts = [
        'data' => 'array',
        'is_read' => 'boolean',
        'read_at' => 'datetime',
    ];

    public function getIconAttribute(): string
    {
        return match($this->type) {
            'user_created' => 'fas fa-user-plus',
            'recipe_created' => 'fas fa-utensils',
            'newsletter_subscription' => 'fas fa-envelope',
            'user_status_changed' => 'fas fa-user-cog',
            default => 'fas fa-bell',
        };
    }

    public function getColorAttribute(): string
    {
        return match($this->type) {
            'user_created' => 'text-green-600',
            'recipe_created' => 'text-purple-600',
            'newsletter_subscription' => 'text-blue-600',
            'user_status_changed' => 'text-orange-600',
            default => 'text-gray-600',
        };
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recipe extends Model
{
    protected $fillable = [
        'name',
        'ingredients',
        'steps',
        'image_url',
        'image_data',
        'image_type',
        'image_name',
        'cook_time',
        'servings',
        'tags',
    ];

    protected $casts = [
        'ingredients' => 'array',
        'steps' => 'array',
        'tags' => 'array',
    ];

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    /**
     * Get image as data URL for display
     */
    public function getImageDataUrl()
    {
        if ($this->image_data && $this->image_type) {
            return 'data:' . $this->image_type . ';base64,' . $this->image_data;
        }
        return null;
    }

    /**
     * Check if recipe has an image
     */
    public function hasImage()
    {
        return !empty($this->image_data);
    }
}

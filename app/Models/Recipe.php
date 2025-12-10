<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Category;
use App\Models\Review;

class Recipe extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'ingredients',
        'instructions',
        'category_id',
        'image',
        'prep_time',
        'cook_time',
        'servings',
        'difficulty'
    ];

    /** Recipe belongs to a User */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** Recipe belongs to Category */
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    /** Recipe has many reviews */
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    /** Users who favorited this recipe (main relationship) */
    public function favoritedBy()
    {
        return $this->belongsToMany(User::class, 'favorites', 'recipe_id', 'user_id')
            ->withTimestamps();
    }

    /** Alias: Some blade files use favorites() — so we keep it */
    public function favorites()
    {
        return $this->favoritedBy();
    }

    /** Helper: Average rating */
    public function averageRating()
    {
        return $this->reviews()->avg('rating') ?? 0;
    }
}

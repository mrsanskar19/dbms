<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = ['category_id', 'name', 'description', 'price', 'discount', 'stock', 'images'];

    // Product belongs to a Category
    public function category(): BelongsTo {
        return $this->belongsTo(Category::class);
    }

    // Product has many feedbacks (reviews)
    public function feedbacks(): HasMany {
        return $this->hasMany(Feedback::class);
    }
}
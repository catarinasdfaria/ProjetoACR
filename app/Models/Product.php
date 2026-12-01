<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasImage;

    protected $fillable = [
        'category_id', 'name', 'description', 'price', 'pieces', 'dimensions', 'image_url',
    ];

    // Um produto pertence a uma categoria (1:N, lado "muitos")
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** Preço formatado em euros: $product->formatted_price -> "39,90 €" */
    public function getFormattedPriceAttribute(): string
    {
        return number_format((float) $this->price, 2, ',', '.') . ' €';
    }
}

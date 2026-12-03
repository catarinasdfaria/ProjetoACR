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

    // Acessor para formatar o preço com duas casas decimais e símbolo de euro
    public function getFormattedPriceAttribute(): string
    {
        return number_format((float) $this->price, 2, ',', '.') . ' €';
    }
}

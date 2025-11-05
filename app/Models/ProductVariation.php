<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductVariation extends Model
{
    use HasFactory;

    protected $fillable = ['product_id', 'sku', 'stock', 'price', 'attribute', 'value', 'attributes_json'];

    protected $casts = [
        'attributes_json' => 'array',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        "name_hun",
        "name_eng",
        "thumbnail",
        "visible_hun",
        "visible_eng",
        "on_sale",
        "discontinued",
        "stock",
        "unit_price_hun",
        "sqm_price_hun",
        "unit_price_eng",
        "sqm_price_eng",
        "category_id",
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            "visible_hun"=>"boolean",
            "visible_eng"=>"boolean",
            "on_sale"=>"boolean",
            "discontinued"=>"boolean",
        ];
    }

    public function category()
    {
        return $this->belongsTo(ProductGroup::class);
    }
}

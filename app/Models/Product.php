<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        "name",
        "thumbnail",
        "visible_hun",
        "visible_eng",
        "on_sale",
        "discontinued",
        "stock",
        "unit_price",
        "sqm_price",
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
}

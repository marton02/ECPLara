<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductGroup extends Model
{
    use HasFactory;

    protected $fillable = [
        "name_hun",
        "name_eng",
        "subtitle_hun",
        "subtitle_eng",
        "desc_hun",
        "desc_eng",
        "width",
        "height",
        "image",
        "packaging"
    ];

    public function products()
    {
        return $this->hasMany(Product::class, "category_id");
    }
}

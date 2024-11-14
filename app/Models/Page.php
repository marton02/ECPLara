<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use phpDocumentor\Reflection\Types\Boolean;

class Page extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        "name",
        "language",
        "slug",
        "thumbnail",
        "is_protected",
        "home_thumbnail",
        "theme",
        "content",
        "category"
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            "is_protected"=>"boolean",
            "content"=>"json",
        ];
    }

    public function carousels()
    {
        return $this->hasMany(Carousel::class);
    }

    public function accessories()
    {
        return $this->belongsToMany(Accessory::class);
    }
}


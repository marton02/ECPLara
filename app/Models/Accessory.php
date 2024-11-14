<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Accessory extends Model
{
    use HasFactory;

    protected $fillable = [
        "name_hun",
        "name_eng",
        "desc_hun",
        "desc_eng",
        "image",
    ];
}

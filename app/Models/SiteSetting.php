<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        "variable_id",
        "language",
        "value",
    ];

    public function variable()
    {
        return $this->belongsTo(SiteSettingVariable::class);
    }
}

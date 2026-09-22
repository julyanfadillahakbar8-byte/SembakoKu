<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'name_en',
        'slug',
        'icon',
        'description',
        'description_en',
    ];

    /**
     * Get the products for the category.
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function getNameAttribute($value)
    {
        $lang = request()->header('Accept-Language') ?? request()->cookie('sembakoku_lang');
        if (($lang === 'en' || str_starts_with((string)$lang, 'en')) && !empty($this->name_en)) {
            return $this->name_en;
        }
        return $value;
    }

    public function getDescriptionAttribute($value)
    {
        $lang = request()->header('Accept-Language') ?? request()->cookie('sembakoku_lang');
        if (($lang === 'en' || str_starts_with((string)$lang, 'en')) && !empty($this->description_en)) {
            return $this->description_en;
        }
        return $value;
    }
}

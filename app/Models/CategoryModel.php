<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoryModel extends Model
{
    protected $table = 'categories';
    protected $fillable = ['name', 'dec', 'is_active'];
    protected $casts = [
        'is_active' => 'boolean',
    ];
    protected $appends = ['description'];

    public function getDescriptionAttribute()
    {
        return $this->dec;
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'category_id');
    }
}

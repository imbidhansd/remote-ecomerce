<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SellerPackageCategory extends Model
{
    protected $table = 'seller_package_categories';

    protected $fillable = [
        'name',
        'details',
        'parent_id',
        'status',
    ];

    /**
     * Parent category (self relation)
     */
    public function parent()
    {
        return $this->belongsTo(SellerPackageCategory::class, 'parent_id');
    }

    /**
     * Children categories
     */
    public function children()
    {
        return $this->hasMany(SellerPackageCategory::class, 'parent_id');
    }
}

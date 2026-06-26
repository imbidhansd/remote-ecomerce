<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\PreventDemoModeChanges;
use App;

class SellerPackage extends Model
{
    use PreventDemoModeChanges;

    // Allow mass assignment for package fields
    protected $fillable = [
        'services',
        'subcategory_id',
        'commission_rate',
        'product_upload_limit',
        'duration',
        'price',
        'visibility',
        'analytics',
        'support',
        'extras',
        'status',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'commission_rate' => 'decimal:2',
        'product_upload_limit' => 'integer',
        'duration' => 'integer',
        'status' => 'integer',
        'analytics' => 'string',
    ];

    public function getTranslation($field = '', $lang = false){
        $lang = $lang == false ? App::getLocale() : $lang;
        $seller_package_translation = $this->hasMany(SellerPackageTranslation::class)->where('lang', $lang)->first();
        return $seller_package_translation != null ? $seller_package_translation->$field : $this->$field;
    }

    public function seller_package_translations(){
      return $this->hasMany(SellerPackageTranslation::class);
    }

        public function subcategory()
        {
                return $this->belongsTo(\App\Models\SellerPackageCategory::class, 'subcategory_id');
        }

    public function seller_package_payments()
    {
        return $this->hasMany(SelllerPackagePayment::class);
    }

    public function shop()
    {
        return $this->hasOne(Shop::class);
    }

}

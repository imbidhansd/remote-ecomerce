<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\PreventDemoModeChanges;

class Shop extends Model
{
  use PreventDemoModeChanges;


  protected $with = ['user'];

  public function user()
  {
    return $this->belongsTo(User::class);
  }
  
  public function seller_package(){
    return $this->belongsTo(SellerPackage::class);
  }
  public function followers(){
    return $this->hasMany(FollowSeller::class);
  }

  /**
   * Get the product upload limit.
   * Overrides with founding vendor limit if the shop owner is a founding vendor.
   */
  public function getProductUploadLimitAttribute($value)
  {
    if ($this->user && $this->user->isFoundingVendor()) {
      $founding_limit = get_setting('founding_vendor_upload_limit');
      if ($founding_limit != null && $founding_limit != '') {
        return (int) $founding_limit;
      }
    }
    return $value;
  }
}

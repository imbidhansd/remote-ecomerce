<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\PreventDemoModeChanges;

class ShopBlock extends Model
{
    protected $fillable = [
        'shop_id',
        'block_type',
        'image_1', 'title_1', 'description_1', 'button_1_text', 'button_1_link',
        'image_2', 'title_2', 'description_2', 'button_2_text', 'button_2_link',
        'image_3', 'title_3', 'description_3', 'button_3_text', 'button_3_link',
        'image_4', 'title_4', 'description_4', 'button_4_text', 'button_4_link',
        'image_5', 'title_5', 'description_5', 'button_5_text', 'button_5_link'
    ];
}

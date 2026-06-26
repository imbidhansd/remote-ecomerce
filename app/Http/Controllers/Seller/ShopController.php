<?php

namespace App\Http\Controllers\Seller;

use App\Models\BusinessSetting;
use Illuminate\Http\Request;
use App\Models\Shop;
use App\Models\ShopBlock;
use App\Models\User;
use App\Notifications\ShopVerificationNotification;
use Auth;
use Illuminate\Support\Facades\Notification;

class ShopController extends Controller
{
    public function index()
    {
        $shop = Auth::user()->shop;
        return view('seller.shop', compact('shop'));
    }

//  public function update(Request $request)
// {
//     dd($request);
//     $shop = Shop::find($request->shop_id);

//     // Update basic information
//     if ($request->has('name') && $request->has('address')) {
//         if ($request->has('shipping_cost')) {
//             $shop->shipping_cost = $request->shipping_cost;
//         }

//         $shop->name             = $request->name;
//         $shop->address          = $request->address;
//         $shop->phone            = $request->phone;
//         $shop->slug             = preg_replace('/\s+/', '-', $request->name) . '-' . $shop->id;
//         $shop->meta_title       = $request->meta_title;
//         $shop->meta_description = $request->meta_description;
//         $shop->logo             = $request->logo;
//     }

//     // Update location data
//     if ($request->has('delivery_pickup_longitude') && $request->has('delivery_pickup_latitude')) {
//         $shop->delivery_pickup_longitude    = $request->delivery_pickup_longitude;
//         $shop->delivery_pickup_latitude     = $request->delivery_pickup_latitude;
//     }

//     // Update social media links
//     if (
//         $request->has('facebook') ||
//         $request->has('google') ||
//         $request->has('twitter') ||
//         $request->has('youtube') ||
//         $request->has('instagram')
//     ) {
//         $shop->facebook  = $request->facebook;
//         $shop->instagram = $request->instagram;
//         $shop->google    = $request->google;
//         $shop->twitter   = $request->twitter;
//         $shop->youtube   = $request->youtube;
//     }

//     // Update banner and slider data
//     if (
//         $request->has('top_banner') ||
//         $request->has('sliders') ||
//         $request->has('banner_full_width_1') ||
//         $request->has('banners_half_width') ||
//         $request->has('banner_full_width_2')
//     ) {
//         $shop->top_banner              = $request->top_banner;
//         $shop->sliders                 = $request->sliders;
//         $shop->banner_full_width_1     = $request->banner_full_width_1;
//         $shop->banners_half_width      = $request->banners_half_width;
//         $shop->banner_full_width_2     = $request->banner_full_width_2;
//     }

//     // Update new card fields
//     if (
//         $request->has('card_1_title_1') ||
//         $request->has('card_1_description_1') ||
//         $request->has('card_1_title_2') ||
//         $request->has('card_1_description_2') ||
//         $request->has('card_1_title_3') ||
//         $request->has('card_1_description_3') ||
//         $request->has('card_2_title_1') ||
//         $request->has('card_2_description_1') ||
//         $request->has('card_2_title_2') ||
//         $request->has('card_2_description_2') ||
//         $request->has('card_2_title_3') ||
//         $request->has('card_2_description_3')
//     ) {
//         $shop->card_1_title_1       = $request->card_1_title_1;
//         $shop->card_1_description_1 = $request->card_1_description_1;
//         $shop->card_1_title_2       = $request->card_1_title_2;
//         $shop->card_1_description_2 = $request->card_1_description_2;
//         $shop->card_1_title_3       = $request->card_1_title_3;
//         $shop->card_1_description_3 = $request->card_1_description_3;
//         $shop->card_2_title_1       = $request->card_2_title_1;
//         $shop->card_2_description_1 = $request->card_2_description_1;
//         $shop->card_2_title_2       = $request->card_2_title_2;
//         $shop->card_2_description_2 = $request->card_2_description_2;
//         $shop->card_2_title_3       = $request->card_2_title_3;
//         $shop->card_2_description_3 = $request->card_2_description_3;
//     }
    
//       if (
//         $request->has('button1') ||
//         $request->has('button2') ||
//         $request->has('button3') ||
//         $request->has('button4') ||
//         $request->has('link1') ||
//         $request->has('link2') ||
//         $request->has('link3') ||
//         $request->has('link4')
//     ) {
//         $shop->button1 = $request->button1;
//         $shop->button2 = $request->button2;
//         $shop->button3 = $request->button3;
//         $shop->button4 = $request->button4;
//         $shop->link1   = $request->link1;
//         $shop->link2   = $request->link2;
//         $shop->link3   = $request->link3;
//         $shop->link4   = $request->link4;
//     }
    
//      if (
//         $request->has('menu1') ||
//         $request->has('menu2') ||
//         $request->has('menu3') ||
//         $request->has('menu4') ||
//         $request->has('menulink1') ||
//         $request->has('menulink2') ||
//         $request->has('menulink3') ||
//         $request->has('menulink4')
//     ) {
//         $shop->menu1      = $request->menu1;
//         $shop->menu2      = $request->menu2;
//         $shop->menu3      = $request->menu3;
//         $shop->menu4      = $request->menu4;
//         $shop->menulink1  = $request->menulink1;
//         $shop->menulink2  = $request->menulink2;
//         $shop->menulink3  = $request->menulink3;
//         $shop->menulink4  = $request->menulink4;
//     }
    
//     if (
//         $request->has('card1_button_1') ||
//         $request->has('card2_button_1') ||
//         $request->has('card3_button_1') ||
//         $request->has('card1_button_2') ||
//         $request->has('card2_button_2') ||
//         $request->has('card3_button_2') ||
//         $request->has('card1_link_1') ||
//         $request->has('card2_link_1') ||
//         $request->has('card3_link_1') ||
//         $request->has('card1_link_2') ||
//         $request->has('card2_link_2') ||
//         $request->has('card3_link_2')
//     ) {
//         $shop->card1_button_1 = $request->card1_button_1;
//         $shop->card2_button_1 = $request->card2_button_1;
//         $shop->card3_button_1 = $request->card3_button_1;
//         $shop->card1_button_2 = $request->card1_button_2;
//         $shop->card2_button_2 = $request->card2_button_2;
//         $shop->card3_button_2 = $request->card3_button_2;
//         $shop->card1_link_1   = $request->card1_link_1;
//         $shop->card2_link_1   = $request->card2_link_1;
//         $shop->card3_link_1   = $request->card3_link_1;
//         $shop->card1_link_2   = $request->card1_link_2;
//         $shop->card2_link_2   = $request->card2_link_2;
//         $shop->card3_link_2   = $request->card3_link_2;
//     }
    
    
//      if (
//         $request->has('personal_description') 
//     ) {
//         $shop->personal_description       = $request->personal_description;
//     }




//     if ($shop->save()) {
//         flash(translate('Your Shop has been updated successfully!'))->success();
//         return back();
//     }

//     flash(translate('Sorry! Something went wrong.'))->error();
//     return back();
// }


public function update(Request $request)
{
  
    $shop = Shop::find($request->shop_id);

    // Update basic shop information
    if ($request->has('name')) {
        $shop->name = $request->name;
        $shop->slug = preg_replace('/\s+/', '-', $request->name) . '-' . $shop->id;
    }

    if ($request->has('address')) {
        $shop->address = $request->address;
    }
    
    if (
        $request->has('button1') ||
        $request->has('button2') ||
        $request->has('button3') ||
        $request->has('button4') ||
        $request->has('link1') ||
        $request->has('link2') ||
        $request->has('link3') ||
        $request->has('link4')
    ) {
        $shop->button1 = $request->button1;
        $shop->button2 = $request->button2;
        $shop->button3 = $request->button3;
        $shop->button4 = $request->button4;
        $shop->link1   = $request->link1;
        $shop->link2   = $request->link2;
        $shop->link3   = $request->link3;
        $shop->link4   = $request->link4;
    }
    
     if (
        $request->has('menu1') ||
        $request->has('menu2') ||
        $request->has('menu3') ||
        $request->has('menu4') ||
        $request->has('menulink1') ||
        $request->has('menulink2') ||
        $request->has('menulink3') ||
        $request->has('menulink4')
    ) {
        $shop->menu1      = $request->menu1;
        $shop->menu2      = $request->menu2;
        $shop->menu3      = $request->menu3;
        $shop->menu4      = $request->menu4;
        $shop->menulink1  = $request->menulink1;
        $shop->menulink2  = $request->menulink2;
        $shop->menulink3  = $request->menulink3;
        $shop->menulink4  = $request->menulink4;
    }

    if ($request->has('phone')) {
        $shop->phone = $request->phone;
    }

    if ($request->has('shipping_cost')) {
        $shop->shipping_cost = $request->shipping_cost;
    }

    if ($request->has('meta_title')) {
        $shop->meta_title = $request->meta_title;
    }

    if ($request->has('meta_description')) {
        $shop->meta_description = $request->meta_description;
    }

    if ($request->has('logo')) {
        $shop->logo = $request->logo;
    }

    // Update location data
    if ($request->has('delivery_pickup_longitude')) {
        $shop->delivery_pickup_longitude = $request->delivery_pickup_longitude;
    }

    if ($request->has('delivery_pickup_latitude')) {
        $shop->delivery_pickup_latitude = $request->delivery_pickup_latitude;
    }

    // Update social media links
    if ($request->has('facebook')) {
        $shop->facebook = $request->facebook;
    }

    if ($request->has('google')) {
        $shop->google = $request->google;
    }

    if ($request->has('twitter')) {
        $shop->twitter = $request->twitter;
    }

    if ($request->has('youtube')) {
        $shop->youtube = $request->youtube;
    }

    if ($request->has('instagram')) {
        $shop->instagram = $request->instagram;
    }

    // Update banner and slider data
    if ($request->has('top_banner')) {
        $shop->top_banner = $request->top_banner;
    }

    if ($request->has('sliders')) {
        $shop->sliders = $request->sliders;
    }

    if ($request->has('banner_full_width_1')) {
        $shop->banner_full_width_1 = $request->banner_full_width_1;
    }

    if ($request->has('banners_half_width')) {
        $shop->banners_half_width = $request->banners_half_width;
    }

    if ($request->has('banner_full_width_2')) {
        $shop->banner_full_width_2 = $request->banner_full_width_2;
    }

    // Update card fields for Card 1
    if ($request->has('card_1_title_1')) {
        $shop->card_1_title_1 = $request->card_1_title_1;
    }

    if ($request->has('card_1_description_1')) {
        $shop->card_1_description_1 = $request->card_1_description_1;
    }

    if ($request->has('card_1_title_2')) {
        $shop->card_1_title_2 = $request->card_1_title_2;
    }

    if ($request->has('card_1_description_2')) {
        $shop->card_1_description_2 = $request->card_1_description_2;
    }

    if ($request->has('card_1_title_3')) {
        $shop->card_1_title_3 = $request->card_1_title_3;
    }

    if ($request->has('card_1_description_3')) {
        $shop->card_1_description_3 = $request->card_1_description_3;
    }

    if ($request->has('card1_button_1')) {
        $shop->card1_button_1 = $request->card1_button_1;
    }

    if ($request->has('card1_link_1')) {
        $shop->card1_link_1 = $request->card1_link_1;
    }

    if ($request->has('card1_button_2')) {
        $shop->card1_button_2 = $request->card1_button_2;
    }

    if ($request->has('card1_link_2')) {
        $shop->card1_link_2 = $request->card1_link_2;
    }

    // Update card fields for Card 2
    if ($request->has('card_2_title_1')) {
        $shop->card_2_title_1 = $request->card_2_title_1;
    }

    if ($request->has('card_2_description_1')) {
        $shop->card_2_description_1 = $request->card_2_description_1;
    }

    if ($request->has('card_2_title_2')) {
        $shop->card_2_title_2 = $request->card_2_title_2;
    }

    if ($request->has('card_2_description_2')) {
        $shop->card_2_description_2 = $request->card_2_description_2;
    }

    if ($request->has('card_2_title_3')) {
        $shop->card_2_title_3 = $request->card_2_title_3;
    }

    if ($request->has('card_2_description_3')) {
        $shop->card_2_description_3 = $request->card_2_description_3;
    }

    if ($request->has('card2_button_1')) {
        $shop->card2_button_1 = $request->card2_button_1;
    }

    if ($request->has('card2_link_1')) {
        $shop->card2_link_1 = $request->card2_link_1;
    }

    if ($request->has('card2_button_2')) {
        $shop->card2_button_2 = $request->card2_button_2;
    }

    if ($request->has('card2_link_2')) {
        $shop->card2_link_2 = $request->card2_link_2;
    }

    // Update card fields for Card 3
    if ($request->has('card_3_title_1')) {
        $shop->card_3_title_1 = $request->card_3_title_1;
    }

    if ($request->has('card_3_description_1')) {
        $shop->card_3_description_1 = $request->card_3_description_1;
    }

    if ($request->has('card_3_title_2')) {
        $shop->card_3_title_2 = $request->card_3_title_2;
    }

    if ($request->has('card_3_description_2')) {
        $shop->card_3_description_2 = $request->card_3_description_2;
    }

    if ($request->has('card_3_title_3')) {
        $shop->card_3_title_3 = $request->card_3_title_3;
    }

    if ($request->has('card_3_description_3')) {
        $shop->card_3_description_3 = $request->card_3_description_3;
    }

    if ($request->has('card3_button_1')) {
        $shop->card3_button_1 = $request->card3_button_1;
    }

    if ($request->has('card3_link_1')) {
        $shop->card3_link_1 = $request->card3_link_1;
    }

    if ($request->has('card3_button_2')) {
        $shop->card3_button_2 = $request->card3_button_2;
    }

    if ($request->has('card3_link_2')) {
        $shop->card3_link_2 = $request->card3_link_2;
    }

    // Update personal description if provided
    if ($request->has('personal_description')) {
        $shop->personal_description = $request->personal_description;
    }
    
    //icons
    if (isset($request->icon1)) {
        $shop->icon1 = $request->icon1;
    }
    if ($request->has('icon2')) {
        $shop->icon2 = $request->icon2;
    }
    if ($request->has('icon3')) {
        $shop->icon3 = $request->icon3;
    }
    if ($request->has('icon4')) {
        $shop->icon4 = $request->icon4;
    }

    // Save the changes and return the response
    if ($shop->save()) {
        flash(translate('Your Shop has been updated successfully!'))->success();
        return back();
    }
    
    
    

    flash(translate('Sorry! Something went wrong.'))->error();
    return back();
}



    public function verify_form()
    {
        if (Auth::user()->shop->verification_info == null) {
            $shop = Auth::user()->shop;
            return view('seller.verify_form', compact('shop'));
        } else {
            flash(translate('Sorry! You have sent verification request already.'))->error();
            return back();
        }
    }

    public function verify_form_store(Request $request)
    {
        $data = array();
        $i = 0;
        foreach (json_decode(BusinessSetting::where('type', 'verification_form')->first()->value) as $key => $element) {
            $item = array();
            if ($element->type == 'text') {
                $item['type'] = 'text';
                $item['label'] = $element->label;
                $item['value'] = $request['element_' . $i];
            } elseif ($element->type == 'select' || $element->type == 'radio') {
                $item['type'] = 'select';
                $item['label'] = $element->label;
                $item['value'] = $request['element_' . $i];
            } elseif ($element->type == 'multi_select') {
                $item['type'] = 'multi_select';
                $item['label'] = $element->label;
                $item['value'] = json_encode($request['element_' . $i]);
            } elseif ($element->type == 'file') {
                $item['type'] = 'file';
                $item['label'] = $element->label;
                $item['value'] = $request['element_' . $i]->store('uploads/verification_form');
            }
            array_push($data, $item);
            $i++;
        }
        $shop = Auth::user()->shop;
        $shop->verification_info = json_encode($data);
        if ($shop->save()) {
            $users = User::findMany([User::where('user_type', 'admin')->first()->id]);
            $data = array();
            $data['shop'] = $shop;
            $data['status'] = 'submitted';
            $data['notification_type_id'] = get_notification_type('shop_verify_request_submitted', 'type')->id;
            Notification::send($users, new ShopVerificationNotification($data));
            
            flash(translate('Your shop verification request has been submitted successfully!'))->success();
            return redirect()->route('seller.dashboard');
        }

        flash(translate('Sorry! Something went wrong.'))->error();
        return back();
    }

    public function show()
    {
    }
    
    
    
    public function updateBlocks(Request $request)
{
    $shop = Shop::find($request->shop_id);
    
    if($request->block_type=="top"){
    // Top Block
    $topBlock = ShopBlock::updateOrCreate(
        ['shop_id' => $shop->id, 'block_type' => 'top'],
        [
            'image_1' => $request->input('image_1'),
            'title_1' => $request->input('title_1'),
            'description_1' => $request->input('description_1'),
            'button_1_text' => $request->input('button_1_text'),
            'button_1_link' => $request->input('button_1_link'),
    
            'image_2' => $request->input('image_2'),
            'title_2' => $request->input('title_2'),
            'description_2' => $request->input('description_2'),
            'button_2_text' => $request->input('button_2_text'),
            'button_2_link' => $request->input('button_2_link'),
    
            'image_3' => $request->input('image_3'),
            'title_3' => $request->input('title_3'),
            'description_3' => $request->input('description_3'),
            'button_3_text' => $request->input('button_3_text'),
            'button_3_link' => $request->input('button_3_link'),
    
            'image_4' => $request->input('image_4'),
            'title_4' => $request->input('title_4'),
            'description_4' => $request->input('description_4'),
            'button_4_text' => $request->input('button_4_text'),
            'button_4_link' => $request->input('button_4_link'),
            'image_5' => $request->input('image_5'),
            'title_5' => $request->input('title_5'),
            'description_5' => $request->input('description_5'),
            'button_5_text' => $request->input('button_5_text'),
            'button_5_link' => $request->input('button_5_link'),
        ]
    );
    }
    
    if($request->block_type=="middle"){
    // Bottom Block
    $bottomBlock = ShopBlock::updateOrCreate(
        ['shop_id' => $shop->id, 'block_type' => 'middle'],
        [
            'image_1' => $request->input('image_1'),
            'title_1' => $request->input('title_1'),
            'description_1' => $request->input('description_1'),
            'button_1_text' => $request->input('button_1_text'),
            'button_1_link' => $request->input('button_1_link'),
    
            'image_2' => $request->input('image_2'),
            'title_2' => $request->input('title_2'),
            'description_2' => $request->input('description_2'),
            'button_2_text' => $request->input('button_2_text'),
            'button_2_link' => $request->input('button_2_link'),
    
            'image_3' => $request->input('image_3'),
            'title_3' => $request->input('title_3'),
            'description_3' => $request->input('description_3'),
            'button_3_text' => $request->input('button_3_text'),
            'button_3_link' => $request->input('button_3_link'),
    
            'image_4' => $request->input('image_4'),
            'title_4' => $request->input('title_4'),
            'description_4' => $request->input('description_4'),
            'button_4_text' => $request->input('button_4_text'),
            'button_4_link' => $request->input('button_4_link'),
            
            'image_5' => $request->input('image_5'),
            'title_5' => $request->input('title_5'),
            'description_5' => $request->input('description_5'),
            'button_5_text' => $request->input('button_5_text'),
            'button_5_link' => $request->input('button_5_link'),
        ]
    );
    }
    
    if($request->block_type=="bottom"){
    // Bottom Block
    $bottomBlock = ShopBlock::updateOrCreate(
        ['shop_id' => $shop->id, 'block_type' => 'bottom'],
        [
            'image_1' => $request->input('image_1'),
            'title_1' => $request->input('title_1'),
            'description_1' => $request->input('description_1'),
            'button_1_text' => $request->input('button_1_text'),
            'button_1_link' => $request->input('button_1_link'),
    
            'image_2' => $request->input('image_2'),
            'title_2' => $request->input('title_2'),
            'description_2' => $request->input('description_2'),
            'button_2_text' => $request->input('button_2_text'),
            'button_2_link' => $request->input('button_2_link'),
    
            'image_3' => $request->input('image_3'),
            'title_3' => $request->input('title_3'),
            'description_3' => $request->input('description_3'),
            'button_3_text' => $request->input('button_3_text'),
            'button_3_link' => $request->input('button_3_link'),
    
            'image_4' => $request->input('image_4'),
            'title_4' => $request->input('title_4'),
            'description_4' => $request->input('description_4'),
            'button_4_text' => $request->input('button_4_text'),
            'button_4_link' => $request->input('button_4_link'),
            
            'image_5' => $request->input('image_5'),
            'title_5' => $request->input('title_5'),
            'description_5' => $request->input('description_5'),
            'button_5_text' => $request->input('button_5_text'),
            'button_5_link' => $request->input('button_5_link'),
        ]
    );
    }

    flash(translate('Blocks updated successfully'))->success();
    return back();
}

private function uploadImage($image, $existingImage = null)
{
    if ($image) {
        return $image->store('uploads/shop', 'public');
    }
    return $existingImage;
}

    
    
}

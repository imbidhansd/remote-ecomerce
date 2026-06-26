<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Shop;
use App\Models\SellerPackage;

class SubscriptionController extends Controller
{
    /**
     * Show the subscription details page.
     */
    public function index()
    {
        $user = Auth::user();
        $shop = Shop::where('user_id', $user->id)->first();

        $sellerPackage = null;
        if ($shop && $shop->seller_package_id) {
            $sellerPackage = SellerPackage::find($shop->seller_package_id);
        }

        $payment = \App\Models\SellerPackagePayment::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->first();

        return view('seller.subscription.index', compact('shop', 'sellerPackage', 'payment'));
    }
}

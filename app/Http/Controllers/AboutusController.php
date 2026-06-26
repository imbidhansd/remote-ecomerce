<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shop;
use App\Models\User;
use Auth;

class AboutusController extends Controller
{
    public function index()
    {
        // return $shop = Auth::user()->shop;

        $shop = Shop::first();

        // Render the exact blade file stored in seller_marketplace directory
        return view()->file(resource_path('views/seller_marketplace/about_us.blade.php'), compact('shop'));
    }
}

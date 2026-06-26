<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shop;
use App\Models\User;
use Auth;

class InfluencerController extends Controller
{
    public function index()
    {
        // return $shop = Auth::user()->shop;

        $shop = Shop::first();

        return view('frontend.influencer.index', compact('shop'));
    }
}

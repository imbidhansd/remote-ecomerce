<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shop;
use App\Models\User;
use Auth;

class CelebrityController extends Controller
{
    public function index()
    {
        $shop = Shop::first();

        return view('frontend.celebrity.index', compact('shop'));
    }
}

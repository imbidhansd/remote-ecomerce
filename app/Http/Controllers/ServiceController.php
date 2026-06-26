<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shop;
use App\Models\User;
use Auth;

class ServiceController extends Controller
{
    public function index()
    {
        // return $shop = Auth::user()->shop;

        $shop = Shop::first();

        return view('frontend.service.index', compact('shop'));
    }
}

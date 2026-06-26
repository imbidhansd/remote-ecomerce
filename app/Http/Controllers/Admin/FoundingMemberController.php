<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Shop;

class FoundingMemberController extends Controller
{
    /**
     * Display a listing of founding customers.
     */
    public function customers()
    {
        $limit = get_setting('founding_customer_count', 0);
        $users = User::where('user_type', 'customer')
            ->orderBy('id', 'asc')
            ->limit($limit)
            ->paginate(15);
            
        return view('backend.founding_member.customers', compact('users'));
    }

    /**
     * Display a listing of founding vendors.
     */
    public function vendors()
    {
        $limit = get_setting('founding_vendor_count', 0);
        $shops = Shop::with('user')
            ->orderBy('id', 'asc')
            ->limit($limit)
            ->paginate(15);
            
        return view('backend.founding_member.vendors', compact('shops'));
    }
}

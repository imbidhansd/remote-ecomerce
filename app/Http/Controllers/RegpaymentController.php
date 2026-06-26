<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RegpaymentController extends Controller
{
    public function create()
    {
        return view('reg-payment');
    }

    public function store(Request $request)
    {
        // Handle form submission
        // Example:
        // dd($request->all());

        return back()->with('success', 'Registration successful!');
    }
}



?>

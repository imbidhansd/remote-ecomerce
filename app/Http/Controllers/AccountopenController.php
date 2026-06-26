<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AccountopenController extends Controller
{
    public function create()
    {
        return view('accountopen');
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

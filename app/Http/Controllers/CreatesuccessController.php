<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CreatesuccessController extends Controller
{
    public function create()
    {
        return view('create-success');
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

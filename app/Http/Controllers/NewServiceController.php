<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NewServiceController extends Controller
{
    /**
     * Display the services listing page.
     */
    public function index()
    {
        // Static view;
        return view('newservices.index');
    }

    /**
     * Display a service details page.
     */
    public function show()
    {
        // Static view;
        return view('newservices.show');
    }
}

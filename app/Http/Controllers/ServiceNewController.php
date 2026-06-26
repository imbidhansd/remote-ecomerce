<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ServiceNewController extends Controller
{
    public function index()
    {
        // এখানে তুমি যেকোনো ডেটা পাঠাতে পারো, আপাতত শুধু ভিউ রিটার্ন করছি
        return view('servicenew');
    }
}

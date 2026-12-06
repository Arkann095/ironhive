<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function orders()
    {
        $orders = auth()->user()->orders()->latest()->paginate(10);
        return view('orders', compact('orders'));
    }
}

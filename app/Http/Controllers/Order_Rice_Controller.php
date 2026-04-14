<?php

namespace App\Http\Controllers;

use App\Models\Order_Rice;

use Illuminate\Http\Request;

class Order_Rice_Controller extends Controller
{
    public function index()
    {
        $orders = Order_Rice::all();
        return view('Order_Rice', compact('orders'));
    }
}

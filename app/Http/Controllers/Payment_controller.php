<?php

namespace App\Http\Controllers;

use App\Models\Payment;

use Illuminate\Http\Request;

class Payment_controller extends Controller
{
    public function index()
    {
        $payments = Payment::all();
        return view('Payment', compact('payments'));
    }
}

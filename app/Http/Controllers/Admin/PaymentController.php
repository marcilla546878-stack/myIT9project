<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('order')->orderBy('created_at', 'desc')->get();
        return view('admin.payments.index', compact('payments'));
    }

    public function show($payment_id)
    {
        $payment = Payment::with('order')->findOrFail($payment_id);
        return view('admin.payments.show', compact('payment'));
    }
}

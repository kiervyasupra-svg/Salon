<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Appointment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with(['appointment.service'])->latest()->paginate(10);
        return view('payments.index', compact('payments'));
    }

    public function show(Payment $payment)
    {
        $payment->load(['appointment.service']);
        return view('payments.show', compact('payment'));
    }

    public function edit(Payment $payment)
    {
        $payment->load(['appointment.service']);
        return view('payments.edit', compact('payment'));
    }

    public function update(Request $request, Payment $payment)
    {
        $request->validate([
            'status'         => 'required|in:unpaid,paid',
            'payment_method' => 'nullable|in:cash,card,gcash,online',
            'notes'          => 'nullable|string',
        ]);

        $data = $request->only(['status', 'payment_method', 'notes']);

        if ($request->status === 'paid' && $payment->status === 'unpaid') {
            $data['paid_at'] = now();
            // Mark appointment as completed
            $payment->appointment->update(['status' => 'completed']);
        }

        if ($request->status === 'unpaid') {
            $data['paid_at'] = null;
        }

        $payment->update($data);

        return redirect()->route('payments.index')->with('success', 'Payment status updated successfully.');
    }
}
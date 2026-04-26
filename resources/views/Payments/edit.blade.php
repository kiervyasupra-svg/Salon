@extends('layouts.app')
@section('title', 'Process Payment')

@section('content')
<div class="mb-4">
    <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Back to Payments
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <!-- Booking Summary -->
        <div class="card mb-3">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold text-muted">Booking Summary</h6>
            </div>
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-6">
                        <small class="text-muted">Customer</small>
                        <p class="fw-semibold mb-0">{{ $payment->appointment->customer_name }}</p>
                    </div>
                    <div class="col-6">
                        <small class="text-muted">Service</small>
                        <p class="fw-semibold mb-0">{{ $payment->appointment->service->name }}</p>
                    </div>
                    <div class="col-6">
                        <small class="text-muted">Appointment</small>
                        <p class="mb-0">{{ $payment->appointment->appointment_date->format('M d, Y h:i A') }}</p>
                    </div>
                    <div class="col-6">
                        <small class="text-muted">Duration</small>
                        <p class="mb-0">{{ $payment->appointment->service->duration }}</p>
                    </div>
                </div>
                <hr>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-muted fw-semibold">Total Amount</span>
                    <span class="fs-4 fw-bold" style="color:#d63384;">₱{{ number_format($payment->amount, 2) }}</span>
                </div>
            </div>
        </div>

        <!-- Payment Form -->
        <div class="card">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold" style="color:#a0195e;">
                    <i class="bi bi-credit-card me-2"></i>Process Payment
                </h6>
            </div>
            <div class="card-body p-4">
                @if($errors->any())
                    <div class="alert alert-danger border-0">
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('payments.update', $payment) }}" method="POST">
                    @csrf @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Payment Status <span class="text-danger">*</span></label>
                        <div class="d-flex gap-3">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="status" value="paid" id="paid"
                                       {{ old('status', $payment->status) === 'paid' ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold text-success" for="paid">
                                    <i class="bi bi-check-circle me-1"></i>Paid
                                </label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="status" value="unpaid" id="unpaid"
                                       {{ old('status', $payment->status) === 'unpaid' ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold text-danger" for="unpaid">
                                    <i class="bi bi-x-circle me-1"></i>Unpaid
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Payment Method</label>
                        <select name="payment_method" class="form-select">
                            <option value="">-- Select Method --</option>
                            <option value="cash" {{ old('payment_method', $payment->payment_method) === 'cash' ? 'selected' : '' }}>💵 Cash</option>
                            <option value="card" {{ old('payment_method', $payment->payment_method) === 'card' ? 'selected' : '' }}>💳 Credit/Debit Card</option>
                            <option value="gcash" {{ old('payment_method', $payment->payment_method) === 'gcash' ? 'selected' : '' }}>📱 GCash</option>
                            <option value="online" {{ old('payment_method', $payment->payment_method) === 'online' ? 'selected' : '' }}>🌐 Online Transfer</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Notes</label>
                        <textarea name="notes" rows="2" class="form-control"
                                  placeholder="Any notes about this payment...">{{ old('notes', $payment->notes) }}</textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-pink px-4">
                            <i class="bi bi-check-circle me-1"></i>Update Payment
                        </button>
                        <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@extends('layouts.app')
@section('title', 'Appointment Details')

@section('content')
<div class="mb-4 d-flex gap-2">
    <a href="{{ route('appointments.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
    <a href="{{ route('appointments.edit', $appointment) }}" class="btn btn-outline-primary btn-sm">
        <i class="bi bi-pencil me-1"></i>Edit
    </a>
    @if($appointment->payment)
    <a href="{{ route('payments.edit', $appointment->payment) }}" class="btn btn-pink btn-sm">
        <i class="bi bi-credit-card me-1"></i>Manage Payment
    </a>
    @endif
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold" style="color:#a0195e;">
                    <i class="bi bi-calendar-event me-2"></i>Appointment Details
                </h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="text-muted small mb-1">Customer Name</div>
                        <div class="fw-semibold">{{ $appointment->customer_name }}</div>
                    </div>
                    <div class="col-6">
                        <div class="text-muted small mb-1">Status</div>
                        <span class="badge badge-{{ $appointment->status }} px-2 py-1 rounded-pill">
                            {{ ucfirst($appointment->status) }}
                        </span>
                    </div>
                    <div class="col-6">
                        <div class="text-muted small mb-1">Phone</div>
                        <div>{{ $appointment->customer_phone ?? '—' }}</div>
                    </div>
                    <div class="col-6">
                        <div class="text-muted small mb-1">Email</div>
                        <div>{{ $appointment->customer_email ?? '—' }}</div>
                    </div>
                    <div class="col-6">
                        <div class="text-muted small mb-1">Service</div>
                        <div class="fw-semibold">{{ $appointment->service->name }}</div>
                    </div>
                    <div class="col-6">
                        <div class="text-muted small mb-1">Duration</div>
                        <div>{{ $appointment->service->duration }}</div>
                    </div>
                    <div class="col-6">
                        <div class="text-muted small mb-1">Date</div>
                        <div>{{ $appointment->appointment_date->format('F d, Y') }}</div>
                    </div>
                    <div class="col-6">
                        <div class="text-muted small mb-1">Time</div>
                        <div>{{ $appointment->appointment_date->format('h:i A') }}</div>
                    </div>
                    <div class="col-6">
                        <div class="text-muted small mb-1">Service Price</div>
                        <div class="fw-bold fs-5" style="color:#d63384;">₱{{ number_format($appointment->service->price, 2) }}</div>
                    </div>
                    @if($appointment->notes)
                    <div class="col-12">
                        <div class="text-muted small mb-1">Notes</div>
                        <div class="p-3 rounded" style="background:#f9f9f9;">{{ $appointment->notes }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold" style="color:#a0195e;">
                    <i class="bi bi-credit-card me-2"></i>Payment Info
                </h6>
            </div>
            <div class="card-body">
                @if($appointment->payment)
                    <div class="text-center mb-3">
                        @if($appointment->payment->status === 'paid')
                            <div style="background:#d1fae5;border-radius:50%;width:64px;height:64px;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;">
                                <i class="bi bi-check-circle-fill text-success" style="font-size:2rem;"></i>
                            </div>
                        @else
                            <div style="background:#fee2e2;border-radius:50%;width:64px;height:64px;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;">
                                <i class="bi bi-clock-fill text-danger" style="font-size:2rem;"></i>
                            </div>
                        @endif
                        <span class="badge badge-{{ $appointment->payment->status }} px-3 py-2 rounded-pill fs-6">
                            {{ ucfirst($appointment->payment->status) }}
                        </span>
                    </div>
                    <table class="table table-sm table-borderless">
                        <tr>
                            <td class="text-muted">Amount</td>
                            <td class="fw-bold text-end">₱{{ number_format($appointment->payment->amount, 2) }}</td>
                        </tr>
                        @if($appointment->payment->payment_method)
                        <tr>
                            <td class="text-muted">Method</td>
                            <td class="text-end text-capitalize">{{ $appointment->payment->payment_method }}</td>
                        </tr>
                        @endif
                        @if($appointment->payment->paid_at)
                        <tr>
                            <td class="text-muted">Paid At</td>
                            <td class="text-end">{{ $appointment->payment->paid_at->format('M d, Y h:i A') }}</td>
                        </tr>
                        @endif
                    </table>
                    @if($appointment->payment->status === 'unpaid')
                    <a href="{{ route('payments.edit', $appointment->payment) }}" class="btn btn-pink w-100 mt-2">
                        <i class="bi bi-credit-card me-1"></i>Process Payment
                    </a>
                    @endif
                @else
                    <p class="text-muted text-center py-3">No payment record found.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
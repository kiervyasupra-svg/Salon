@extends('layouts.app')
@section('title', 'Payments')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="mb-1 fw-bold" style="color:#a0195e;">Payment History</h5>
        <small class="text-muted">Track all transactions</small>
    </div>
</div>

<!-- Summary Row -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 h-100" style="background:linear-gradient(135deg,#059669,#10b981);">
            <div class="card-body text-white">
                <div class="small opacity-75 mb-1">Total Paid</div>
                <div class="fw-bold fs-4">
                    ₱{{ number_format($payments->where('status','paid')->sum('amount'), 2) }}
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 h-100" style="background:linear-gradient(135deg,#dc2626,#ef4444);">
            <div class="card-body text-white">
                <div class="small opacity-75 mb-1">Total Unpaid</div>
                <div class="fw-bold fs-4">
                    ₱{{ number_format($payments->where('status','unpaid')->sum('amount'), 2) }}
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 h-100" style="background:linear-gradient(135deg,#a0195e,#d63384);">
            <div class="card-body text-white">
                <div class="small opacity-75 mb-1">Total Records</div>
                <div class="fw-bold fs-4">{{ $payments->total() }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Customer</th>
                        <th>Service</th>
                        <th>Appointment</th>
                        <th>Amount</th>
                        <th>Method</th>
                        <th>Status</th>
                        <th>Paid At</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $i => $payment)
                    <tr>
                        <td class="text-muted small">{{ $payments->firstItem() + $i }}</td>
                        <td class="fw-semibold">{{ $payment->appointment->customer_name }}</td>
                        <td>{{ $payment->appointment->service->name }}</td>
                        <td>
                            <div>{{ $payment->appointment->appointment_date->format('M d, Y') }}</div>
                            <small class="text-muted">{{ $payment->appointment->appointment_date->format('h:i A') }}</small>
                        </td>
                        <td class="fw-bold" style="color:#d63384;">₱{{ number_format($payment->amount, 2) }}</td>
                        <td>
                            @if($payment->payment_method)
                                <span class="badge bg-light text-dark border text-capitalize">{{ $payment->payment_method }}</span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge badge-{{ $payment->status }} px-2 py-1 rounded-pill">
                                {{ ucfirst($payment->status) }}
                            </span>
                        </td>
                        <td>
                            @if($payment->paid_at)
                                <div>{{ $payment->paid_at->format('M d, Y') }}</div>
                                <small class="text-muted">{{ $payment->paid_at->format('h:i A') }}</small>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($payment->status === 'unpaid')
                            <a href="{{ route('payments.edit', $payment) }}" class="btn btn-sm btn-pink">
                                <i class="bi bi-credit-card me-1"></i>Pay
                            </a>
                            @else
                            <a href="{{ route('payments.show', $payment) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-eye"></i>
                            </a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <i class="bi bi-credit-card" style="font-size:2.5rem;opacity:0.2;"></i>
                            <p class="mt-2">No payment records found</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($payments->hasPages())
    <div class="card-footer bg-white d-flex justify-content-center">
        {{ $payments->links() }}
    </div>
    @endif
</div>
@endsection
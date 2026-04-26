@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div style="background:#fce7f3;border-radius:12px;padding:14px;">
                    <i class="bi bi-grid-fill" style="font-size:1.5rem;color:#d63384;"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Services</div>
                    <div class="fw-bold fs-4">{{ $totalServices }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100" style="border-left-color:#7c3aed;">
            <div class="card-body d-flex align-items-center gap-3">
                <div style="background:#ede9fe;border-radius:12px;padding:14px;">
                    <i class="bi bi-calendar-check-fill" style="font-size:1.5rem;color:#7c3aed;"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Bookings</div>
                    <div class="fw-bold fs-4">{{ $totalAppointments }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100" style="border-left-color:#059669;">
            <div class="card-body d-flex align-items-center gap-3">
                <div style="background:#d1fae5;border-radius:12px;padding:14px;">
                    <i class="bi bi-cash-stack" style="font-size:1.5rem;color:#059669;"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Revenue</div>
                    <div class="fw-bold fs-4">₱{{ number_format($totalPaid, 2) }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100" style="border-left-color:#dc2626;">
            <div class="card-body d-flex align-items-center gap-3">
                <div style="background:#fee2e2;border-radius:12px;padding:14px;">
                    <i class="bi bi-hourglass-split" style="font-size:1.5rem;color:#dc2626;"></i>
                </div>
                <div>
                    <div class="text-muted small">Pending Payments</div>
                    <div class="fw-bold fs-4">₱{{ number_format($totalUnpaid, 2) }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body d-flex gap-2 flex-wrap">
                <a href="{{ route('appointments.create') }}" class="btn btn-pink">
                    <i class="bi bi-plus-circle me-1"></i>New Appointment
                </a>
                <a href="{{ route('services.create') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-plus me-1"></i>Add Service
                </a>
                <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-credit-card me-1"></i>View Payments
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Recent Appointments -->
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h6 class="mb-0 fw-bold" style="color:#a0195e;">
            <i class="bi bi-clock-history me-2"></i>Recent Appointments
        </h6>
        <a href="{{ route('appointments.index') }}" class="btn btn-sm btn-outline-secondary">View All</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Customer</th>
                        <th>Service</th>
                        <th>Date & Time</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Payment</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentAppointments as $appt)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $appt->customer_name }}</div>
                            <small class="text-muted">{{ $appt->customer_phone }}</small>
                        </td>
                        <td>{{ $appt->service->name }}</td>
                        <td>{{ $appt->appointment_date->format('M d, Y h:i A') }}</td>
                        <td>₱{{ number_format($appt->service->price, 2) }}</td>
                        <td>
                            <span class="badge badge-{{ $appt->status }} px-2 py-1 rounded-pill">
                                {{ ucfirst($appt->status) }}
                            </span>
                        </td>
                        <td>
                            @if($appt->payment)
                                <span class="badge badge-{{ $appt->payment->status }} px-2 py-1 rounded-pill">
                                    {{ ucfirst($appt->payment->status) }}
                                </span>
                            @else
                                <span class="text-muted small">N/A</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            <i class="bi bi-calendar-x" style="font-size:2rem;opacity:0.3;"></i>
                            <p class="mt-2 mb-0">No appointments yet</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
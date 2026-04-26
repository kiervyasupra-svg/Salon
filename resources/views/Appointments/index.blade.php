@extends('layouts.app')
@section('title', 'Appointments')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="mb-1 fw-bold" style="color:#a0195e;">Appointments</h5>
        <small class="text-muted">All bookings and schedules</small>
    </div>
    <a href="{{ route('appointments.create') }}" class="btn btn-pink">
        <i class="bi bi-plus-circle me-1"></i>New Appointment
    </a>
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
                        <th>Date & Time</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Payment</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($appointments as $i => $appt)
                    <tr>
                        <td class="text-muted small">{{ $appointments->firstItem() + $i }}</td>
                        <td>
                            <div class="fw-semibold">{{ $appt->customer_name }}</div>
                            <small class="text-muted">
                                {{ $appt->customer_phone ?? '' }}
                                {{ $appt->customer_email ? ' · '.$appt->customer_email : '' }}
                            </small>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $appt->service->name }}</span>
                        </td>
                        <td>
                            <div>{{ $appt->appointment_date->format('M d, Y') }}</div>
                            <small class="text-muted">{{ $appt->appointment_date->format('h:i A') }}</small>
                        </td>
                        <td class="fw-semibold" style="color:#059669;">₱{{ number_format($appt->service->price, 2) }}</td>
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
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('appointments.show', $appt) }}" class="btn btn-sm btn-outline-secondary me-1" title="View">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('appointments.edit', $appt) }}" class="btn btn-sm btn-outline-primary me-1" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('appointments.destroy', $appt) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Delete this appointment?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bi bi-calendar-x" style="font-size:2.5rem;opacity:0.2;"></i>
                            <p class="mt-2 mb-3">No appointments yet</p>
                            <a href="{{ route('appointments.create') }}" class="btn btn-pink btn-sm">Book First Appointment</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($appointments->hasPages())
    <div class="card-footer bg-white d-flex justify-content-center">
        {{ $appointments->links() }}
    </div>
    @endif
</div>
@endsection
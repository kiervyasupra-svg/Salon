@extends('layouts.app')
@section('title', 'New Appointment')

@section('content')
<div class="mb-4">
    <a href="{{ route('appointments.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Back to Appointments
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold" style="color:#a0195e;">
                    <i class="bi bi-calendar-plus me-2"></i>Book New Appointment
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

                <form action="{{ route('appointments.store') }}" method="POST">
                    @csrf

                    <h6 class="fw-bold mb-3 text-muted small text-uppercase letter-spacing">Customer Information</h6>
                    <div class="row g-3 mb-3">
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Customer Name <span class="text-danger">*</span></label>
                            <input type="text" name="customer_name" class="form-control @error('customer_name') is-invalid @enderror"
                                   value="{{ old('customer_name') }}" placeholder="Full name">
                            @error('customer_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Phone Number</label>
                            <input type="text" name="customer_phone" class="form-control @error('customer_phone') is-invalid @enderror"
                                   value="{{ old('customer_phone') }}" placeholder="09XX XXX XXXX">
                            @error('customer_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email Address</label>
                            <input type="email" name="customer_email" class="form-control @error('customer_email') is-invalid @enderror"
                                   value="{{ old('customer_email') }}" placeholder="email@example.com">
                            @error('customer_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <hr class="my-4">
                    <h6 class="fw-bold mb-3 text-muted small text-uppercase">Booking Details</h6>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Service <span class="text-danger">*</span></label>
                            <select name="service_id" id="service_id" class="form-select @error('service_id') is-invalid @enderror"
                                    onchange="updatePrice(this)">
                                <option value="">-- Select a Service --</option>
                                @foreach($services as $service)
                                    <option value="{{ $service->id }}"
                                            data-price="{{ $service->price }}"
                                            data-duration="{{ $service->duration }}"
                                            {{ old('service_id') == $service->id ? 'selected' : '' }}>
                                        {{ $service->name }} — ₱{{ number_format($service->price, 2) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('service_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Appointment Date & Time <span class="text-danger">*</span></label>
                            <input type="datetime-local" name="appointment_date"
                                   class="form-control @error('appointment_date') is-invalid @enderror"
                                   value="{{ old('appointment_date') }}"
                                   min="{{ now()->addHour()->format('Y-m-d\TH:i') }}">
                            @error('appointment_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <!-- Service Info Preview -->
                    <div id="service-preview" class="alert border-0 mb-3" style="background:#fce7f3;display:none;">
                        <div class="d-flex gap-4">
                            <div><small class="text-muted">Price</small><br><strong id="preview-price" style="color:#d63384;"></strong></div>
                            <div><small class="text-muted">Duration</small><br><strong id="preview-duration" class="text-dark"></strong></div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Notes</label>
                        <textarea name="notes" rows="2" class="form-control"
                                  placeholder="Any special requests or notes...">{{ old('notes') }}</textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-pink px-4">
                            <i class="bi bi-calendar-check me-1"></i>Book Appointment
                        </button>
                        <a href="{{ route('appointments.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function updatePrice(select) {
    const opt = select.options[select.selectedIndex];
    const price = opt.dataset.price;
    const duration = opt.dataset.duration;
    const preview = document.getElementById('service-preview');
    if (price) {
        document.getElementById('preview-price').textContent = '₱' + parseFloat(price).toLocaleString('en-PH', {minimumFractionDigits: 2});
        document.getElementById('preview-duration').textContent = duration;
        preview.style.display = 'block';
    } else {
        preview.style.display = 'none';
    }
}
</script>
@endpush
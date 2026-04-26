@extends('layouts.app')
@section('title', 'Services')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="mb-1 fw-bold" style="color:#a0195e;">Salon Services</h5>
        <small class="text-muted">Manage all nail & salon services</small>
    </div>
    <a href="{{ route('services.create') }}" class="btn btn-pink">
        <i class="bi bi-plus-circle me-1"></i>Add Service
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Service Name</th>
                        <th>Price</th>
                        <th>Duration</th>
                        <th>Description</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($services as $i => $service)
                    <tr>
                        <td class="text-muted small">{{ $services->firstItem() + $i }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div style="background:#fce7f3;border-radius:8px;padding:8px;">
                                    <i class="bi bi-scissors" style="color:#d63384;"></i>
                                </div>
                                <span class="fw-semibold">{{ $service->name }}</span>
                            </div>
                        </td>
                        <td class="fw-bold" style="color:#059669;">₱{{ number_format($service->price, 2) }}</td>
                        <td>
                            <span class="badge bg-light text-dark border">
                                <i class="bi bi-clock me-1"></i>{{ $service->duration }}
                            </span>
                        </td>
                        <td class="text-muted small">{{ Str::limit($service->description, 50) ?? '—' }}</td>
                        <td class="text-center">
                            <a href="{{ route('services.edit', $service) }}" class="btn btn-sm btn-outline-primary me-1">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('services.destroy', $service) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Delete this service?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-scissors" style="font-size:2.5rem;opacity:0.2;"></i>
                            <p class="mt-2 mb-3">No services added yet</p>
                            <a href="{{ route('services.create') }}" class="btn btn-pink btn-sm">Add First Service</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($services->hasPages())
    <div class="card-footer bg-white d-flex justify-content-center">
        {{ $services->links() }}
    </div>
    @endif
</div>
@endsection
<x-guest-layout>
    <h5 class="text-center mb-4 fw-bold" style="color:#a0195e;">Welcome Back</h5>

    @if ($errors->any())
        <div class="alert alert-danger border-0">
            <i class="bi bi-exclamation-triangle me-1"></i>
            {{ $errors->first() }}
        </div>
    @endif

    @if (session('status'))
        <div class="alert alert-success border-0">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold text-muted">Email Address</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0">
                    <i class="bi bi-envelope" style="color:#d63384;"></i>
                </span>
                <input type="email" name="email" class="form-control border-start-0 @error('email') is-invalid @enderror"
                       value="{{ old('email') }}" required autofocus placeholder="admin@salon.com">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold text-muted">Password</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0">
                    <i class="bi bi-lock" style="color:#d63384;"></i>
                </span>
                <input type="password" name="password" class="form-control border-start-0 @error('password') is-invalid @enderror"
                       required placeholder="••••••••">
            </div>
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" name="remember" id="remember">
            <label class="form-check-label text-muted" for="remember">Remember me</label>
        </div>

        <button type="submit" class="btn btn-primary w-100 rounded-pill mt-1">
            <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
        </button>
    </form>
</x-guest-layout>
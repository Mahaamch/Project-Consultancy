<!-- Include Bootstrap 5 CDN if not already -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        background: linear-gradient(to right, #4facfe, #00f2fe);
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        font-family: 'Segoe UI', sans-serif;
    }

    .card {
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        max-width: 500px;
        width: 100%;
    }

    .card-header {
        background-color: #fff;
        border-bottom: none;
        text-align: center;
        padding-bottom: 0;
    }

    .card-body {
        padding-top: 0;
    }

    label {
        font-weight: 500;
    }

    .form-control {
        height: 45px;
        border-radius: 10px;
    }

    .btn-primary {
        width: 100%;
        border-radius: 10px;
        height: 45px;
        background-color: #007bff;
        border: none;
    }

    .btn-primary:hover {
        background-color: #0069d9;
    }

    .text-danger {
        font-size: 0.85rem;
    }
</style>

<div class="card">
    <div class="card-header">
        <h3>🔒 Reset Password</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('password.update') }}">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">

            <div class="mb-3">
                <label for="email" class="form-label">📧 Email Address</label>
                <input id="email" type="email"
                       class="form-control form-control-sm @error('email') is-invalid @enderror"
                       name="email" value="{{ old('email') ?? request()->email }}" readonly required autofocus>
                @error('email')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">🔑 New Password</label>
                <input id="password" type="password"
                       class="form-control form-control-sm @error('password') is-invalid @enderror"
                       name="password" required>
                @error('password')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-4">
                <label for="password-confirm" class="form-label">✅ Confirm Password</label>
                <input id="password-confirm" type="password"
                       class="form-control form-control-sm"
                       name="password_confirmation" required>
            </div>

            <button type="submit" class="btn btn-primary">Reset Password</button>
        </form>
    </div>
</div>

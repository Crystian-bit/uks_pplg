<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — MediSkatel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/uks-style.css') }}">
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 p-3" style="background: linear-gradient(135deg, #FFF1F2 0%, #F6F8FB 50%, #E6F7F5 100%);">

<div class="dash-card" style="max-width: 420px; width: 100%; padding: 2rem;">
    <div class="text-center mb-4">
        <div class="brand-logo mx-auto mb-3" style="width: 52px; height: 52px; font-size: 1.5rem;">
            <i class="bi bi-heart-pulse-fill"></i>
        </div>
        <h4 class="fw-bold mb-1">MediSkatel</h4>
        <p class="text-muted small mb-0">Unit Kesehatan Sekolah • SMK Telkom Banjarbaru</p>
        <p class="text-muted small mb-0">Silakan masuk menggunakan akun petugas atau admin</p>
    </div>

    @if (session('success'))
        <div class="alert alert-success small py-2">{{ session('success') }}</div>
    @endif

    <form action="{{ route('login.process') }}" method="POST" autocomplete="off">
        @csrf
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" autocomplete="off" required autofocus>
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <div class="input-group has-validation">
                <input type="password" name="password" id="passwordInput" class="form-control @error('password') is-invalid @enderror" autocomplete="new-password" required>
                <button class="btn btn-outline-secondary" type="button" id="togglePassword" title="Tampilkan / Sembunyikan Password">
                    <i class="bi bi-eye" id="togglePasswordIcon"></i>
                </button>
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" name="remember" id="remember">
            <label class="form-check-label small text-muted" for="remember">Ingat sesi saya</label>
        </div>

       <button type="submit" class="btn btn-danger w-100 py-2 fw-bold">
            <i class="bi bi-box-arrow-in-right me-1"></i> Login
        </button>
</div>

<script>
    const passwordInput = document.getElementById('passwordInput');
    const togglePassword = document.getElementById('togglePassword');
    const togglePasswordIcon = document.getElementById('togglePasswordIcon');

    togglePassword.addEventListener('click', function () {
        const isHidden = passwordInput.type === 'password';
        passwordInput.type = isHidden ? 'text' : 'password';
        togglePasswordIcon.classList.toggle('bi-eye', !isHidden);
        togglePasswordIcon.classList.toggle('bi-eye-slash', isHidden);
    });
</script>

</body>
</html>
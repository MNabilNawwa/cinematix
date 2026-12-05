<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cinematix</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-cinematix.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/cinematix.css') }}" rel="stylesheet">
</head>
<body class="auth-wrap">
    <div class="auth-box w-100 px-3 py-4">
        <a class="brand d-inline-flex align-items-center justify-content-center w-100 mb-4 fs-2" href="{{ route('home') }}">
            <img src="{{ asset('images/logo-cinematix.png') }}" alt="Cinematix" width="36" height="36" class="me-2">CINEMA<span>TIX</span>
        </a>

        <div class="card auth-card">
            <div class="card-body p-4 p-md-5">
                @yield('content')
            </div>
        </div>

        <p class="text-center text-secondary small mt-3 mb-0">&copy; 2026 Cinematix</p>
    </div>
</body>
</html>
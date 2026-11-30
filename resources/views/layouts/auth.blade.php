<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cinematix</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/cinematix.css') }}" rel="stylesheet">
</head>
<body class="auth-wrap">
    <div class="auth-box w-100 px-3 py-4">
        <a class="brand d-block text-center mb-4 fs-2" href="{{ route('home') }}">
            <i class="bi bi-film text-orange me-1"></i>CINEMA<span>TIX</span>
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
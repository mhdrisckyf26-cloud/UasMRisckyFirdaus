<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'PSB SMK Jaya')</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }
        .hero {
            background: linear-gradient(135deg, #0d6efd, #0b5ed7);
            color: white;
            padding: 100px 0;
        }
        .hero h1 {
            font-weight: 700;
        }
        .hero p {
            font-size: 1.1rem;
        }
        .feature-card {
            transition: transform 0.3s;
        }
        .feature-card:hover {
            transform: translateY(-5px);
        }
        footer {
            font-size: 14px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">PSB SMK Jaya</a>
        <div class="ms-auto">
            @auth
                @php
                    $user = auth()->user();
                @endphp

                @if($user->role === 'siswa')
                    <a href="/dashboard-siswa" class="btn btn-outline-light btn-sm me-2">Dashboard</a>
                @elseif($user->role === 'admin')
                    <a href="/dashboard-admin" class="btn btn-outline-light btn-sm me-2">Admin</a>
                @endif

                <form method="POST" action="{{ url('/logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">Logout</button>
                </form>
            @else
                <a href="/login" class="btn btn-outline-light btn-sm me-2">Login</a>
                <a href="/register" class="btn btn-success btn-sm">Daftar</a>
            @endauth
        </div>
    </div>
</nav>


<!-- Content -->
@yield('content')

<!-- Footer -->
<footer class="bg-dark text-white text-center py-3 mt-5">
    © {{ date('Y') }} Muhammad Riscky Firdaus
</footer>

</body>
</html>

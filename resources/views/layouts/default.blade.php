<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Family Management System">
    <meta name="keywords" content="family, management, laravel, form">
    <meta name="author" content="Your Name">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Family App')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <style>
        body {
            background-color: #f5f7fa;
        }
        .card {
            border-radius: 10px;
        }
        .navbar {
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
    </style>

    @stack('styles')
</head>
<body>

<!-- 🔝 Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="/">Family App</a>

        <div>
            <a href="/" class="btn btn-sm btn-light">Form</a>
            <a href="/families" class="btn btn-sm btn-warning">Family List</a>
        </div>
    </div>
</nav>

<!-- 📦 Content -->
<div class="container mt-4">
    @yield('content')
</div>

<!-- 🔻 Footer -->
<footer class="text-center mt-5 mb-3 text-muted">
    © {{ date('Y') }} Family App | All Rights Reserved
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Global Scripts -->
<script>
    // Global alert auto-hide
    setTimeout(() => {
        document.querySelectorAll('.alert').forEach(el => el.remove());
    }, 3000);
</script>

@stack('scripts')

</body>
</html>
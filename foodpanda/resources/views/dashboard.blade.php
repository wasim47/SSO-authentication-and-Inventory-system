<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Food Panda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>

    <aside class="sidebar shadow">
        <div class="mb-5 px-2">
            <h4 class="text-white fw-bold d-flex align-items-center">
                <i class="bi bi-shop-window text-info me-2"></i> Food Panda
            </h4>
        </div>

        <nav class="nav flex-column">
            <a href="{{ route('dashboard') }}" class="nav-link-custom active">
                <i class="bi bi-grid-fill"></i> Dashboard
            </a>
            <a href="#" class="nav-link-custom">
                <i class="bi bi-egg-fried"></i> Restaurants
            </a>
            <a href="#" class="nav-link-custom">
                <i class="bi bi-geo-alt-fill"></i> Location
            </a>
            <a href="#" class="nav-link-custom">
                <i class="bi bi-people-fill"></i> Users
            </a>
        </nav>

        <form method="POST" action="{{ route('logout') }}" class="mt-auto">
            @csrf
            <button class="logout-btn">
                <i class="bi bi-box-arrow-left me-2"></i> Sign Out
            </button>
        </form>
    </aside>

    <main class="main-content">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold text-light">Welcome, {{ $userName }}</h2>
                    <p class="text-muted">You are logged in via SSO.</p>
                </div>
                
            </div>

            <div class="card border-0 shadow-sm p-4 rounded-4 bg-white">
                <p class="mb-0">Dashboard detail</p>
            </div>
        </div>
    </main>

</body>
</html>
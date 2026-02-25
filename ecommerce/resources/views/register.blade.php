<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zavisoft Ecommerce - Create Account</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" type="text/css">
</head>
<body>

<div class="login-card">
    <div class="text-center mb-4">
        <div class="shop-logo">
            <img src="{{ asset('assets/images/logo.png') }}" alt="Zavisoft Logo" style="max-width: 180px;"> 
        </div>
    </div>

    @if($errors->any())
    <div class="alert alert-danger py-2" style="font-size: 0.85rem;">
        <ul class="mb-0 list-unstyled">
            @foreach($errors->all() as $error)
                <li><i class="bi bi-exclamation-circle-fill me-2"></i> {{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('register.submit') }}">
        @csrf
        
        <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" class="form-control" name="name" value="{{ old('name') }}" placeholder="Mohammad Wasim" required autofocus>
        </div>

        <div class="mb-3">
            <label class="form-label">Email Address</label>
            <input type="email" class="form-control" name="email" value="{{ old('email') }}" placeholder="wasim.html@gmail.com" required>
        </div>
        
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" class="form-control" name="password" placeholder="••••••••" required>
            <div class="form-text" style="font-size: 0.75rem;">Must be at least 8 characters.</div>
        </div>

        <div class="mb-4">
            <label class="form-label">Confirm Password</label>
            <input type="password" class="form-control" name="password_confirmation" placeholder="••••••••" required>
        </div>

        <button class="btn btn-primary w-100 mb-3">Create Account</button>
    </form>

    <div class="divider"><span>OR</span></div>

    <p class="text-center mt-4 text-muted" style="font-size: 0.85rem;">
        Already have an account? <a href="{{ route('login') }}" class="text-decoration-none fw-bold" style="color: var(--primary-main);">Sign In</a>
    </p>
</div>

</body>
</html>
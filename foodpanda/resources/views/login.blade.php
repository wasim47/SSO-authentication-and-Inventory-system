<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SSO Login | Zavisoft Foodpanda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" type="text/css">
    
    
</head>
<body>

<div class="login-card">
    <div class="text-center mb-4">
        <div class="shop-logo"><img src="{{ asset('assets/images/logo.png') }}"> </div>
        <!-- <div class="shop-logo"><i class="bi bi-lock"></i> Login</div> -->
    </div>

    @if($errors->any())
    <div class="alert alert-danger py-2" style="font-size: 0.85rem;">
        <i class="bi bi-exclamation-circle-fill me-2"></i> {{ $errors->first() }}
    </div>
    @endif

    <form method="POST" action="{{ route('login.submit') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Email Address</label>
            <input type="email" class="form-control" name="email" placeholder="name@company.com" required>
        </div>
        
        <div class="mb-3">
            <div class="d-flex justify-content-between">
                <label class="form-label">Password</label>
            </div>
            <input type="password" class="form-control" name="password" placeholder="••••••••" required>
        </div>

        <button class="btn btn-primary w-100 mb-3">Sign In</button>
    </form>


    <p class="text-center mt-4 text-muted" style="font-size: 0.85rem;">
        Don't have an account? <a href="{{ route('register') }}" class="text-decoration-none fw-bold" style="color: #0eb3af;">Create one</a>
    </p>
</div>

</body>
</html>
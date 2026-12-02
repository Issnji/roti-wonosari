<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Roti Wonosari</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Roti Wonosari CSS -->
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card card-roti-wonosari border-0">
                    <div class="card-body p-4 p-md-5">
                        
                        <!-- Header Logo & Title -->
                        <div class="text-center mb-4">
                            <h3 class="brand-title mb-1">Roti Wonosari</h3>
                            <p class="brand-subtitle">Silakan masuk ke akun Anda</p>
                        </div>

                        <!-- Validation Errors -->
                        @if ($errors->any())
                            <div class="alert alert-roti mb-4">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- Form Login -->
                        <form method="POST" action="{{ url('/login') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" id="email" name="email"
                                    class="form-control"
                                    placeholder="nama@email.com"
                                    value="{{ old('email') }}" required autofocus>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" id="password" name="password" 
                                    class="form-control"
                                    placeholder="••••••••" required>
                            </div>

                            <div class="card-body p-4 text-center">
                                <p class="text-muted mb-4">Atau</p>
                                <p class="text-muted mb-4">Gunakan akun Google Anda untuk login</p>
                                <a href="{{ route('google.redirect') }}"class="btn btn-outline-dark w-100 d-flex align-items-center justify-content-center gap-2 py-2">
                                    <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg"width="20" alt="Google">
                                    Login dengan Google
                                </a>
                            </div>
                            <div class="form-check mb-4">
                                <input type="checkbox" name="remember" id="remember" class="form-check-input">
                                <label for="remember" class="form-check-label">
                                    Ingat saya
                                </label>
                            </div>
                            
                            <button type="submit" class="btn btn-roti-primary w-100">
                                Masuk
                            </button>
                        </form>

                        <!-- Footer Link -->
                        <p class="mt-4 mb-0 text-center text-muted small">
                            Belum punya akun?
                            <a href="{{ url('/register') }}" class="link-roti">Daftar sekarang</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
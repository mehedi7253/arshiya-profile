<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — Arshiya Technology</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --navy: #0B132B;
            --cyan: #38B6C9;
            --cyan-dark: #0E9AA7;
        }
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #0B132B 0%, #152244 60%, #0E4D64 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        h1, h2, h3, h4, h5 { font-family: 'Plus Jakarta Sans', sans-serif; }
        .login-card {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.35);
            overflow: hidden;
            max-width: 440px;
            width: 100%;
        }
        .login-header {
            background: #F8FAFC;
            border-bottom: 1px solid #E2E8F0;
            padding: 32px 28px 24px;
            text-align: center;
        }
        .brand-badge {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            background: linear-gradient(135deg, var(--cyan), var(--cyan-dark));
            color: #fff;
            font-weight: 800;
            font-size: 1.35rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
            box-shadow: 0 8px 20px rgba(56, 182, 201, 0.35);
        }
        .form-control {
            padding: 12px 14px;
            border-radius: 10px;
            border: 1px solid #CBD5E1;
            font-size: 0.95rem;
        }
        .form-control:focus {
            border-color: var(--cyan);
            box-shadow: 0 0 0 0.2rem rgba(56, 182, 201, 0.2);
        }
        .btn-login {
            background: var(--cyan);
            color: var(--navy);
            font-weight: 700;
            padding: 12px;
            border-radius: 10px;
            border: none;
            transition: all 0.25s ease;
        }
        .btn-login:hover {
            background: var(--cyan-dark);
            color: #ffffff;
            transform: translateY(-1px);
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="login-header">
        <div class="brand-badge">AT</div>
        <h4 class="fw-bold mb-1" style="color: var(--navy);">Arshiya Technology</h4>
        <p class="text-muted small mb-0">The Click of Confidence — Admin Control Panel</p>
    </div>

    <div class="p-4 p-sm-5 pt-4">
        @if ($errors->any())
            <div class="alert alert-danger py-2 px-3 small rounded-3">
                <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold small text-secondary">Admin Email</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope text-muted"></i></span>
                    <input type="email" name="email" value="{{ old('email', 'admin@arshiyatechnology.com') }}"
                           class="form-control border-start-0" placeholder="admin@arshiyatechnology.com" required autofocus>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold small text-secondary">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock text-muted"></i></span>
                    <input type="password" name="password" id="passwordInput"
                           class="form-control border-start-0 border-end-0" placeholder="••••••••" required>
                    <button type="button" class="input-group-text bg-light border-start-0" onclick="togglePass()">
                        <i class="bi bi-eye text-muted" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label small text-muted" for="remember">Remember me</label>
                </div>
                <a href="{{ route('home') }}" class="small text-decoration-none fw-semibold" style="color: var(--cyan-dark);">
                    <i class="bi bi-arrow-left me-1"></i> Back to Website
                </a>
            </div>

            <button type="submit" class="btn btn-login w-100">
                <i class="bi bi-box-arrow-in-right me-1"></i> Sign In to Dashboard
            </button>
        </form>
    </div>
</div>

<script>
    function togglePass() {
        const input = document.getElementById('passwordInput');
        const icon = document.getElementById('eyeIcon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    }
</script>
</body>
</html>

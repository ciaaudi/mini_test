<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Sales Inventory System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: #07111f;
            display: grid;
            place-items: center;
            color: #182333;
        }

        .login-card {
            width: min(440px, calc(100vw - 2rem));
            background: #fff;
            border-radius: 8px;
            padding: 2rem;
            box-shadow: 0 24px 80px rgba(0, 0, 0, .35);
        }

        .brand-icon {
            width: 48px;
            height: 48px;
            border-radius: 8px;
            background: #2dd4bf;
            color: #07111f;
            display: grid;
            place-items: center;
            font-size: 1.4rem;
        }

        .btn-primary {
            background: #15395e;
            border-color: #15395e;
        }
    </style>
</head>
<body>
    <main class="login-card">
        <div class="d-flex align-items-center gap-3 mb-4">
            <div class="brand-icon">
                <i class="bi bi-box-seam"></i>
            </div>
            <div>
                <h1 class="h4 mb-0">Sales Inventory</h1>
                <div class="text-muted">Sign in to continue</div>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.store') }}" method="POST" id="loginForm">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required autofocus>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>
            <div class="form-check mb-4">
                <input type="checkbox" name="remember" value="1" class="form-check-input" id="remember">
                <label for="remember" class="form-check-label">Remember me</label>
            </div>
            <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-box-arrow-in-right"></i> Login
            </button>
        </form>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.getElementById('loginForm').addEventListener('submit', async (event) => {
            event.preventDefault();
            const form = event.currentTarget;
            const response = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });
            const payload = await response.json();

            if (!response.ok || !payload.success) {
                Swal.fire({
                    icon: 'error',
                    title: 'Login Failed',
                    text: payload.message || Object.values(payload.errors || {}).flat()[0] || 'Please check your credentials.',
                });
                return;
            }

            window.location.href = payload.redirect;
        });
    </script>
</body>
</html>

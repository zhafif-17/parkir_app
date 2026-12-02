<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Parkir Kendaraan</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
<style>
    :root {
        --app-font-body: 'Inter', sans-serif;
        --app-font-heading: 'Plus Jakarta Sans', sans-serif;
        --app-primary: #087f6c;
        --bs-primary: var(--app-primary);
        --bs-primary-rgb: 8, 127, 108;
    }
    body {
        background: #f4f6fb;
        min-height: 100vh;
        display: flex;
        align-items: center;
        font-family: var(--app-font-body);
        font-variant-numeric: tabular-nums;
    }
    button, input, select, textarea, .btn { font-family: var(--app-font-body); }
    h1, h2, h3, h4, h5, h6 { font-family: var(--app-font-heading); }
    .login-card { max-width: 400px; margin: auto; border: 1px solid #e5e9f0; border-radius: 9px; box-shadow: 0 2px 8px rgba(24, 39, 61, .08); }
    .login-logo { width: 48px; height: 48px; object-fit: contain; }
    .password-input-group .form-control,
    .password-toggle { min-height: 44px; }
    .btn-dark {
        --bs-btn-color: #fff;
        --bs-btn-bg: var(--app-primary);
        --bs-btn-border-color: var(--app-primary);
        --bs-btn-hover-color: #fff;
        --bs-btn-hover-bg: #066554;
        --bs-btn-hover-border-color: #066554;
        --bs-btn-active-bg: #055748;
        --bs-btn-active-border-color: #055748;
    }
</style>
</head>
<body>
<div class="container">
    <div class="card login-card">
        <div class="card-body p-4">
            <div class="text-center mb-3">
                <img class="login-logo" src="<?= base_url('assets/images/parking-sign.png') ?>" width="48" height="48" alt="">
                <h4 class="mt-2 mb-0">Parkir Kendaraan</h4>
                <small class="text-muted">Silakan masuk untuk melanjutkan</small>
            </div>

            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger py-2"><?= $this->session->flashdata('error') ?></div>
            <?php endif; ?>

            <?= form_open('auth/login') // form_open() otomatis menyisipkan hidden field CSRF token ?>
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required autofocus>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group password-input-group">
                        <input type="password" id="password" name="password" class="form-control" required>
                        <button type="button" class="btn btn-outline-dark password-toggle" aria-label="Tampilkan password" aria-pressed="false">
                            <i class="fa-solid fa-eye" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
                <button type="submit" class="btn btn-dark w-100">
                    <i class="fa-solid fa-right-to-bracket me-1"></i> Login
                </button>
            <?= form_close() ?>
            <hr>
            <p class="text-muted small mb-0 text-center">
                Demo: <code>admin / admin123</code> (Administrator)<br>
                <code>petugas / petugas123</code> (Petugas Parkir)
            </p>
        </div>
    </div>
</div>
<script>
    const passwordInput = document.getElementById('password');
    const passwordToggle = document.querySelector('.password-toggle');
    const passwordIcon = passwordToggle.querySelector('i');

    passwordToggle.addEventListener('click', function () {
        const isVisible = passwordInput.type === 'text';
        passwordInput.type = isVisible ? 'password' : 'text';
        passwordToggle.setAttribute('aria-pressed', String(!isVisible));
        passwordToggle.setAttribute('aria-label', isVisible ? 'Tampilkan password' : 'Sembunyikan password');
        passwordIcon.classList.toggle('fa-eye', isVisible);
        passwordIcon.classList.toggle('fa-eye-slash', !isVisible);
    });
</script>
</body>
</html>

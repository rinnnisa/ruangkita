<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — RuangKita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #edf3fa, #f8fafc);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-size: 0.92rem;
        }
        .auth-card {
            max-width: 400px;
            width: 100%;
            border: 0;
            border-radius: 16px;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
        }
        input[type="password"]::-ms-reveal,
        input[type="password"]::-ms-clear {
            display: none;
        }
        .pw-wrapper {
            position: relative;
        }
        .pw-wrapper input {
            padding-right: 2.5rem;
        }
        .pw-toggle-btn {
            position: absolute;
            top: 50%;
            right: 0.65rem;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            padding: 0;
            color: #495057;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .pw-toggle-btn:hover {
            color: #0d6efd;
        }
    </style>
</head>
<body>
<div class="container py-4">
    <div class="card auth-card mx-auto p-4">
        <div class="text-center mb-3">
            <span class="badge text-bg-primary mb-2">RuangKita.</span>
            <h4 class="fw-bold mb-1">Selamat Datang</h4>
            <p class="text-muted small mb-0">Masuk untuk meminjam atau mengelola ruang</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.process') }}" autocomplete="off">
            @csrf
            <div class="mb-3">
                <label class="form-label small fw-semibold">Email</label>
                <input type="email" name="email" class="form-control form-control-sm py-2" value="{{ old('email') }}" placeholder="nama@gmail.com" autocomplete="off" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold">Password</label>
                <div class="pw-wrapper">
                    <input type="password" id="login_password" name="password" class="form-control form-control-sm py-2" placeholder="Masukkan password" autocomplete="new-password" required>
                    <button type="button" class="pw-toggle-btn" onclick="togglePw('login_password', this)" aria-label="Tampilkan atau sembunyikan password">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                    </button>
                </div>
            </div>
            <button type="submit" class="btn btn-primary w-100 fw-semibold py-2">Masuk</button>
        </form>

        <hr class="my-3">

        <div class="text-center">
            <p class="small text-muted mb-2">Belum punya akun?</p>
            <a href="{{ route('register') }}" class="btn btn-outline-primary btn-sm w-100 fw-semibold">Daftar Akun Baru</a>
        </div>
    </div>
</div>

<script>
    const eyeOpenSvg = `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>`;
    const eyeOffSvg = `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>`;

    function togglePw(id, btn) {
        const input = document.getElementById(id);
        if (input.type === 'password') {
            input.type = 'text';
            btn.innerHTML = eyeOffSvg;
        } else {
            input.type = 'password';
            btn.innerHTML = eyeOpenSvg;
        }
    }
</script>
</body>
</html>
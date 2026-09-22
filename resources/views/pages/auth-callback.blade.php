<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menghubungkan Akun Google... — SembakoKu</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-icon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background: #f8fafc;
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            margin: 0;
            padding: 20px;
        }
        .auth-callback-box {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.02);
            padding: 40px 32px;
            text-align: center;
            max-width: 400px;
            width: 100%;
            border: 1px solid #e2e8f0;
        }
        .spinner {
            width: 48px;
            height: 48px;
            border: 4px solid #dcfce7;
            border-top: 4px solid #16a34a;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            margin: 0 auto 20px;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="auth-callback-box">
        <div class="spinner"></div>
        <h2 style="font-size: 1.25rem; color: #0f172a; margin: 0 0 8px 0; font-weight: 700;">Login Berhasil!</h2>
        <p style="font-size: 0.88rem; color: #64748b; margin: 0; line-height: 1.5;">Sedang mengalihkan Anda ke halaman SembakoKu...</p>
    </div>

    <script>
        (function() {
            const token = @json($token ?? '');
            const user = @json($user ?? null);

            if (token && user) {
                localStorage.setItem('sembakoku_token', token);
                localStorage.setItem('sembakoku_user', JSON.stringify(user));
                localStorage.setItem('sembakoku_role', user.role || 'customer');

                // Redirect based on user role
                setTimeout(function() {
                    if (user.role === 'admin') {
                        window.location.href = "{{ url('/admin-dashboard') }}";
                    } else {
                        const redirectAfter = sessionStorage.getItem('redirect_after_login');
                        if (redirectAfter) {
                            sessionStorage.removeItem('redirect_after_login');
                            window.location.href = redirectAfter;
                        } else {
                            window.location.href = "{{ url('/') }}";
                        }
                    }
                }, 300);
            } else {
                window.location.href = "{{ url('/login?error=Otentikasi+gagal') }}";
            }
        })();
    </script>
</body>
</html>

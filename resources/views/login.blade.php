<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name') }} - Login</title>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
        <style>
            :root { --bg: #f5f7fb; --panel: #ffffff; --text: #0f172a; --muted: #64748b; --border: #e2e8f0; --brand: #6d57ff; --shadow: 0 10px 30px rgba(15, 23, 42, 0.08); }
            * { box-sizing: border-box; }
            body { margin: 0; font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; background: var(--bg); color: var(--text); }
            .wrap { min-height: 100vh; display: grid; place-items: center; padding: 24px; }
            .card { width: min(420px, 100%); background: var(--panel); border: 1px solid var(--border); border-radius: 18px; box-shadow: var(--shadow); padding: 18px; }
            .brand { display:flex; align-items:center; gap:12px; padding: 6px 6px 14px; border-bottom: 1px solid var(--border); margin-bottom: 14px; }
            .logo { width: 44px; height: 44px; border-radius: 14px; background: linear-gradient(135deg, var(--brand), #9b8bff); }
            .brand .title { font-weight: 800; font-size: 14px; }
            .brand .sub { font-size: 12px; color: var(--muted); margin-top: 2px; }
            label { display:block; font-size: 12px; font-weight: 700; color: #334155; margin: 12px 0 6px; }
            input { width: 100%; padding: 12px 12px; border-radius: 14px; border: 1px solid var(--border); outline: none; font-size: 13px; background: #ffffff; }
            input:focus { border-color: rgba(109, 87, 255, 0.5); box-shadow: 0 0 0 4px rgba(109, 87, 255, 0.12); }
            .row { display:flex; gap: 10px; margin-top: 14px; align-items: center; flex-wrap: wrap; }
            .btn { flex: 1; background: var(--brand); color: #ffffff; border: 0; padding: 12px 14px; border-radius: 14px; font-weight: 800; cursor: pointer; }
            .btn.secondary { background: #ffffff; color: #1f2937; border: 1px solid var(--border); }
            .hint { margin-top: 12px; font-size: 12px; color: var(--muted); line-height: 1.6; }
            .error { margin-top: 12px; font-size: 12px; color: #b91c1c; background: rgba(248, 113, 113, 0.12); border: 1px solid rgba(248, 113, 113, 0.25); padding: 10px 12px; border-radius: 14px; display: none; }
        </style>
    </head>
    <body>
        <div class="wrap">
            <div class="card">
                <div class="brand">
                    <div class="logo"></div>
                    <div>
                        <div class="title">Aplikasi Pinjam Buku</div>
                        <div class="sub">Login Admin / User</div>
                    </div>
                </div>

                <form id="loginForm">
                    <div class="row" style="gap: 6px;">
                        <label style="margin:0;">Masuk sebagai:</label>
                        <label style="display:flex;align-items:center;gap:6px;">
                            <input type="radio" name="mode" value="admin" checked> Admin
                        </label>
                        <label style="display:flex;align-items:center;gap:6px;">
                            <input type="radio" name="mode" value="user"> User
                        </label>
                    </div>
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" autocomplete="email" placeholder="admin@mail.com" required>

                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" placeholder="password123" required>

                    <div class="row">
                        <button class="btn" type="submit">Login</button>
                        <a class="btn secondary" href="/preview" style="text-decoration:none; text-align:center; display:inline-block;">Dashboard</a>
                        <a class="btn secondary" href="/register" style="text-decoration:none; text-align:center; display:inline-block;">Register</a>
                    </div>  
                </form>

                <div id="errorBox" class="error"></div>
                <div class="hint">
                    Endpoint login:<br>
                    - Admin: <strong>/api/auth/login-admin</strong><br>
                    - User: <strong>/api/auth/login-user</strong><br>
                    Token disimpan di browser untuk akses panel.
                </div>
            </div>
        </div>

        <script>
            const storageKey = 'pinjambuku.jwt';

            function setToken(token) {
                localStorage.setItem(storageKey, token);
            }

            function getErrorMessage(payload) {
                if (!payload) return 'Login gagal.';
                if (payload.message) return payload.message;
                if (payload.errors) {
                    const firstKey = Object.keys(payload.errors)[0];
                    if (firstKey && payload.errors[firstKey] && payload.errors[firstKey][0]) {
                        return payload.errors[firstKey][0];
                    }
                }
                return 'Login gagal.';
            }

            document.getElementById('loginForm').addEventListener('submit', async (e) => {
                e.preventDefault();
                const errorBox = document.getElementById('errorBox');
                errorBox.style.display = 'none';
                errorBox.textContent = '';

                const email = document.getElementById('email').value.trim();
                const password = document.getElementById('password').value;
                const mode = document.querySelector('input[name="mode"]:checked').value;
                const endpoint = mode === 'admin' ? '/api/auth/login-admin' : '/api/auth/login-user';

                try {
                    const res = await fetch(endpoint, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                        body: JSON.stringify({ email, password }),
                    });

                    const payload = await res.json().catch(() => null);
                    if (!res.ok) {
                        errorBox.textContent = getErrorMessage(payload);
                        errorBox.style.display = 'block';
                        return;
                    }

                    const token = payload && (payload.token || payload.access_token);
                    if (!token) {
                        errorBox.textContent = 'Token tidak ditemukan dari response login.';
                        errorBox.style.display = 'block';
                        return;
                    }

                    setToken(token);
                    const me = await fetch('/api/me', { headers: { 'Authorization': 'Bearer ' + token, 'Accept': 'application/json' } }).then(r => r.json()).catch(() => null);
                    const role = me && me.data ? me.data.role : null;
                    if (role === 'admin') {
                        window.location.href = '/admin';
                    } else {
                        window.location.href = '/';
                    }
                } catch (err) {
                    errorBox.textContent = 'Tidak bisa menghubungi server.';
                    errorBox.style.display = 'block';
                }
            });
        </script>
    </body>
</html>

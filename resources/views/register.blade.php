<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name') }} - Register User</title>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
        <style>
            :root { --bg: #f5f7fb; --panel: #ffffff; --text: #0f172a; --muted: #64748b; --border: #e2e8f0; --brand: #6d57ff; --shadow: 0 10px 30px rgba(15, 23, 42, 0.08); }
            * { box-sizing: border-box; }
            body { margin: 0; font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; background: var(--bg); color: var(--text); }
            .wrap { min-height: 100vh; display: grid; place-items: center; padding: 24px; }
            .card { width: min(460px, 100%); background: var(--panel); border: 1px solid var(--border); border-radius: 18px; box-shadow: var(--shadow); padding: 18px; }
            .brand { display:flex; align-items:center; gap:12px; padding: 6px 6px 14px; border-bottom: 1px solid var(--border); margin-bottom: 14px; }
            .logo { width: 44px; height: 44px; border-radius: 14px; background: linear-gradient(135deg, var(--brand), #9b8bff); }
            .brand .title { font-weight: 800; font-size: 14px; }
            .brand .sub { font-size: 12px; color: var(--muted); margin-top: 2px; }
            label { display:block; font-size: 12px; font-weight: 700; color: #334155; margin: 12px 0 6px; }
            input { width: 100%; padding: 12px 12px; border-radius: 14px; border: 1px solid var(--border); outline: none; font-size: 13px; background: #ffffff; }
            input:focus { border-color: rgba(109, 87, 255, 0.5); box-shadow: 0 0 0 4px rgba(109, 87, 255, 0.12); }
            .row { display:flex; gap: 10px; margin-top: 14px; align-items: center; }
            .btn { flex: 1; background: var(--brand); color: #ffffff; border: 0; padding: 12px 14px; border-radius: 14px; font-weight: 800; cursor: pointer; }
            .btn.secondary { background: #ffffff; color: #1f2937; border: 1px solid var(--border); }
            .hint { margin-top: 12px; font-size: 12px; color: var(--muted); line-height: 1.6; }
            .error { margin-top: 12px; font-size: 12px; color: #b91c1c; background: rgba(248, 113, 113, 0.12); border: 1px solid rgba(248, 113, 113, 0.25); padding: 10px 12px; border-radius: 14px; display: none; }
            .ok { margin-top: 12px; font-size: 12px; color: #047857; background: rgba(16, 185, 129, 0.12); border: 1px solid rgba(16, 185, 129, 0.25); padding: 10px 12px; border-radius: 14px; display: none; }
        </style>
    </head>
    <body>
        <div class="wrap">
            <div class="card">
                <div class="brand">
                    <div class="logo"></div>
                    <div>
                        <div class="title">Register User</div>
                        <div class="sub">Aplikasi Pinjam Buku</div>
                    </div>
                </div>

                <form id="regForm">
                    <label for="name">Nama</label>
                    <input id="name" name="name" type="text" placeholder="Nama lengkap" required>

                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" autocomplete="email" placeholder="email@domain.com" required>

                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" autocomplete="new-password" placeholder="min 8 karakter" required>

                    <div class="row">
                        <button class="btn" type="submit">Register</button>
                        <a class="btn secondary" href="/login" style="text-decoration:none; text-align:center; display:inline-block;">Kembali Menu Utama</a>
                    </div>
                </form>

                <div id="errorBox" class="error"></div>
                <div id="okBox" class="ok">Registrasi berhasil. Anda akan diarahkan ke halaman login…</div>
                <div class="hint">
                    Hanya mendaftarkan akun sebagai <strong>user</strong>. Akses admin tidak dibuat di sini.
                </div>
            </div>
        </div>

        <script>
            document.getElementById('regForm').addEventListener('submit', async (e) => {
                e.preventDefault();
                const errorBox = document.getElementById('errorBox');
                const okBox = document.getElementById('okBox');
                errorBox.style.display = 'none'; errorBox.textContent = '';
                okBox.style.display = 'none';

                const name = document.getElementById('name').value.trim();
                const email = document.getElementById('email').value.trim();
                const password = document.getElementById('password').value;

                try {
                    const res = await fetch('/api/auth/register', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ name, email, password }),
                    });
                    const payload = await res.json().catch(() => null);
                    if (!res.ok) {
                        errorBox.textContent = (payload && (payload.message || JSON.stringify(payload.errors))) || 'Registrasi gagal.';
                        errorBox.style.display = 'block';
                        return;
                    }
                    okBox.style.display = 'block';
                    setTimeout(() => { window.location.href = '/login'; }, 1200);
                } catch (err) {
                    errorBox.textContent = 'Tidak bisa menghubungi server.';
                    errorBox.style.display = 'block';
                }
            });
        </script>
    </body>
</html>

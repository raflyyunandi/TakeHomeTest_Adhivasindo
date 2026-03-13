<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }} - Preview User</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
      :root { --bg:#f5f7fb; --panel:#fff; --text:#0f172a; --muted:#64748b; --border:#e2e8f0; --brand:#6d57ff; --shadow:0 10px 30px rgba(15,23,42,.08); }
      *{box-sizing:border-box}
      body{margin:0;font-family:Inter,system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif;background:var(--bg);color:var(--text)}
      .app{display:grid;grid-template-columns:260px 1fr 340px;gap:24px;padding:20px;min-height:100vh}
      .sidebar,.main,.right{background:var(--panel);border:1px solid var(--border);border-radius:18px;box-shadow:var(--shadow)}
      .sidebar{padding:18px}
      .brand{display:flex;gap:10px;align-items:center;padding:8px 10px 16px;border-bottom:1px solid var(--border)}
      .logo{width:34px;height:34px;border-radius:10px;background:linear-gradient(135deg,var(--brand),#9b8bff)}
      .brand h1{font-size:14px;margin:0;letter-spacing:.2px}
      .brand p{margin:2px 0 0;font-size:12px;color:var(--muted)}
      .nav{margin-top:14px;display:grid;gap:6px}
      .nav a{display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:12px;text-decoration:none;color:var(--text);font-weight:800;font-size:13px}
      .nav a .dot{width:10px;height:10px;border-radius:3px;background:#cbd5e1}
      .nav a.active{background:rgba(109,87,255,.12)}
      .nav a.active .dot{background:var(--brand)}
      .nav-sep{margin:14px 0 8px;font-size:11px;color:var(--muted);padding:0 10px;letter-spacing:.8px;text-transform:uppercase}
      .logout{margin-top:12px;padding:10px 12px;border-radius:12px;border:1px dashed var(--border);color:var(--muted);font-weight:800;font-size:13px;background:#fff}
      .main{padding:18px;display:grid;gap:14px}
      .topbar{display:flex;justify-content:space-between;align-items:center;padding-bottom:14px;border-bottom:1px solid var(--border)}
      .title{font-size:14px;font-weight:900;color:#334155}
      .chip{font-size:12px;color:var(--muted);border:1px solid var(--border);padding:8px 10px;border-radius:12px;background:#fff}
      .user-area{border:1px solid var(--border);border-radius:16px;padding:16px;background:#fff}
      .row{display:flex;gap:10px;align-items:center;flex-wrap:wrap}
      .row input,.row button,.row select{padding:10px 12px;border-radius:12px;border:1px solid var(--border);font-size:13px}
      .btn{background:var(--brand);color:#fff;border:0;font-weight:800;cursor:pointer}
      .btn.ghost{background:#fff;color:#1f2937;border:1px solid var(--border)}
      .btn.sm{padding:8px 10px;border-radius:10px;font-size:12px}
      .btn.disabled,.btn:disabled{background:#e2e8f0;color:#64748b;border-color:#e2e8f0;cursor:not-allowed}
      .list{margin-top:12px;display:grid;gap:10px}
      .item{display:flex;align-items:center;justify-content:space-between;gap:10px;border:1px solid var(--border);border-radius:12px;padding:10px 12px;background:#fff}
      .muted{color:var(--muted)}
      .right{padding:18px;display:grid;grid-template-rows:auto auto 1fr;gap:12px}
      .profile{display:flex;justify-content:space-between;align-items:center;gap:10px;border-bottom:1px solid var(--border);padding-bottom:12px}
      .avatar{width:44px;height:44px;border-radius:14px;background:linear-gradient(135deg,#0ea5e9,#22c55e)}
      .profile .name{font-weight:900;font-size:13px}
      .profile .sub{font-size:12px;color:var(--muted)}
      .panel{border:1px solid var(--border);border-radius:16px;padding:14px;background:#fff}
      .panel h4{margin:0 0 10px;font-size:12px;letter-spacing:.9px;text-transform:uppercase;color:var(--muted)}
      @media (max-width:1200px){.app{grid-template-columns:240px 1fr}.right{display:none}}
      @media (max-width:860px){.app{grid-template-columns:1fr}.sidebar{order:2}}
    </style>
  </head>
  <body>
    <div class="app">
      <aside class="sidebar">
        <div class="brand">
          <div class="logo"></div>
          <div>
            <h1>Aplikasi Pinjam Buku</h1>
            <p>Preview (tanpa data)</p>
          </div>
        </div>
        <div class="nav">
          <a class="active" href="/preview"><span class="dot"></span>Dashboard</a>
          <a class="muted" href="#"><span class="dot"></span>Settings</a>
          <a class="muted" href="#"><span class="dot"></span>Calendar</a>
        </div>
        <button class="logout" onclick="location.href='/login'">Ke Login</button>
      </aside>

      <main class="main">
        <div class="topbar">
          <div class="title">PINJAM BUKU</div>
          <div class="chip">Preview</div>
        </div>

        <div class="user-area">
          <div style="font-weight:800; margin-bottom:8px;">Pinjam Buku</div>
          <div class="row">
            <input placeholder="Cari judul / kategori / ISBN..." disabled />
            <select disabled><option>Semua Penerbit</option></select>
            <input placeholder="Filter Kategori" disabled />
            <button class="btn" disabled> Cari </button>
          </div>
          <div class="list">
            <div class="item">
              <div>
                <div style="font-weight:800">Contoh Judul Buku A</div>
                <div class="muted">0001 • Novel • Tersedia</div>
              </div>
              <div><button class="btn sm disabled" disabled>Pinjam</button></div>
            </div>
            <div class="item">
              <div>
                <div style="font-weight:800">Contoh Judul Buku B</div>
                <div class="muted">0002 • Teknologi • Dipinjam</div>
              </div>
              <div><button class="btn sm disabled" disabled>Dipinjam</button></div>
            </div>
            <div class="item">
              <div>
                <div style="font-weight:800">Contoh Judul Buku C</div>
                <div class="muted">0003 • Bisnis • Tersedia</div>
              </div>
              <div><button class="btn sm disabled" disabled>Pinjam</button></div>
            </div>
          </div>
        </div>
      </main>

      <aside class="right">
        <div class="profile">
          <div style="display:flex;align-items:center;gap:12px;">
            <div class="avatar"></div>
            <div>
              <div class="name">Selamat Datang</div>
              <div class="sub">Preview User</div>
            </div>
          </div>
          <div class="chip">JWT</div>
        </div>
        <div class="panel">
          <h4>Info</h4>
          <div class="muted">Ini adalah preview tampilan user tanpa memanggil API.</div>
        </div>
      </aside>
    </div>
  </body>
  </html>

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }} - Pinjam Buku</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
      :root { --bg: #f5f7fb; --panel: #ffffff; --text: #0f172a; --muted: #64748b; --border: #e2e8f0; --brand: #6d57ff; --shadow: 0 10px 30px rgba(15,23,42,.08); }
      * { box-sizing: border-box; }
      body { margin: 0; font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; background: var(--bg); color: var(--text); }
      .app { display: grid; grid-template-columns: 260px 1fr 340px; gap: 24px; padding: 20px; min-height: 100vh; }
      .sidebar, .main, .right { background: var(--panel); border: 1px solid var(--border); border-radius: 18px; box-shadow: var(--shadow); }
      .sidebar { padding: 18px; }
      .brand { display:flex; gap:10px; align-items:center; padding:8px 10px 16px; border-bottom:1px solid var(--border); }
      .logo { width:34px; height:34px; border-radius:10px; background:linear-gradient(135deg, var(--brand), #9b8bff); }
      .brand h1 { font-size:14px; margin:0; letter-spacing:.2px; }
      .brand p { margin:2px 0 0; font-size:12px; color:var(--muted); }
      .nav { margin-top:14px; display:grid; gap:6px; }
      .nav a { display:flex; align-items:center; gap:10px; padding:10px 12px; border-radius:12px; text-decoration:none; color:var(--text); font-weight:800; font-size:13px; }
      .nav a .dot { width:10px; height:10px; border-radius:3px; background:#cbd5e1; }
      .nav a.active { background:rgba(109,87,255,.12); }
      .nav a.active .dot { background:var(--brand); }
      .nav-sep { margin:14px 0 8px; font-size:11px; color:var(--muted); padding:0 10px; letter-spacing:.8px; text-transform:uppercase; }
      .logout { margin-top:12px; padding:10px 12px; border-radius:12px; border:1px dashed var(--border); color:var(--muted); font-weight:800; font-size:13px; width:100%; background:#fff; }
      .main { padding: 18px; display:grid; gap:14px; }
      .topbar { display:flex; justify-content:space-between; align-items:center; padding-bottom:14px; border-bottom:1px solid var(--border); }
      .title { font-size:14px; font-weight:900; color:#334155; }
      .chip { font-size:12px; color:var(--muted); border:1px solid var(--border); padding:8px 10px; border-radius:12px; background:#fff; }
      .user-area { border:1px solid var(--border); border-radius:16px; padding:16px; background:#fff; }
      .row { display:flex; gap:10px; align-items:center; flex-wrap:wrap; }
      .row input, .row button, .row select { padding:10px 12px; border-radius:12px; border:1px solid var(--border); font-size:13px; }
      .btn { background:var(--brand); color:#fff; border:0; font-weight:800; cursor:pointer; }
      .btn.ghost { background:#fff; color:#1f2937; border:1px solid var(--border); }
      .btn.sm { padding:8px 10px; border-radius:10px; font-size:12px; }
      .btn.disabled, .btn:disabled { background:#e2e8f0; color:#64748b; border-color:#e2e8f0; cursor:not-allowed; }
      .list { margin-top:12px; display:grid; gap:10px; }
      .item { display:flex; align-items:center; justify-content:space-between; gap:10px; border:1px solid var(--border); border-radius:12px; padding:10px 12px; background:#fff; }
      .muted { color:var(--muted); }
      .right { padding:18px; display:grid; grid-template-rows:auto auto 1fr; gap:12px; }
      .profile { display:flex; justify-content:space-between; align-items:center; gap:10px; border-bottom:1px solid var(--border); padding-bottom:12px; }
      .avatar { width:44px; height:44px; border-radius:14px; background:linear-gradient(135deg, #0ea5e9, #22c55e); }
      .profile .name { font-weight:900; font-size:13px; }
      .profile .sub { font-size:12px; color:var(--muted); }
      .panel { border:1px solid var(--border); border-radius:16px; padding:14px; background:#fff; }
      .panel h4 { margin:0 0 10px; font-size:12px; letter-spacing:.9px; text-transform:uppercase; color:var(--muted); }
      .modal { position:fixed; inset:0; display:none; align-items:center; justify-content:center; padding:18px; background:rgba(15,23,42,.45); z-index:50; }
      .modal .box { width:min(520px,100%); background:#fff; border:1px solid var(--border); border-radius:18px; box-shadow:var(--shadow); }
      .modal .head { display:flex; align-items:center; justify-content:space-between; padding:14px 16px; border-bottom:1px solid var(--border); }
      .modal .head .h { font-weight:900; font-size:13px; }
      .modal .body { padding:16px; display:grid; gap:10px; }
      .modal .body label { font-size:12px; font-weight:800; color:#334155; margin-bottom:6px; display:block; }
      .modal .body input { width:100%; padding:10px 10px; border-radius:12px; border:1px solid var(--border); }
      .modal .foot { display:flex; gap:10px; justify-content:flex-end; padding:14px 16px; border-top:1px solid var(--border);}
      @media (max-width: 1200px) { .app { grid-template-columns: 240px 1fr; } .right { display:none; } }
      @media (max-width: 860px) { .app { grid-template-columns: 1fr; } .sidebar { order:2; } }
    </style>
  </head>
  <body>
    <div class="app">
      <aside class="sidebar">
        <div class="brand">
          <div class="logo"></div>
          <div>
            <h1>Aplikasi Pinjam Buku</h1>
            <p>Pinjam Buku</p>
          </div>
        </div>
        <div class="nav">
          <a class="active" href="/pinjam"><span class="dot"></span>Pinjam Buku</a>
          <a class="muted" href="/pinjaman"><span class="dot"></span>Pinjaman Saya</a>
        </div>
        <div class="nav-sep">Profile</div>
        <div class="nav">
          <a class="muted" href="#"><span class="dot"></span>Settings</a>
          <a class="muted" href="#"><span class="dot"></span>Calendar</a>
        </div>
        <button class="logout" id="logoutBtn">Log Out</button>
      </aside>

      <main class="main">
        <div class="topbar">
          <div class="title">PINJAM BUKU</div>
          <div class="chip">API: /api</div>
        </div>

        <div class="user-area">
          <div style="font-weight:800; margin-bottom:8px;">Pinjam Buku</div>
          <div class="row">
            <input id="q" placeholder="Cari judul / kategori / ISBN..." />
            <select id="filterPenerbit" style="min-width:160px"><option value="">Semua Penerbit</option></select>
            <input id="filterKategori" placeholder="Filter Kategori" />
            <button id="searchBtn" class="btn">Cari</button>
          </div>
          <div class="list" id="bookList"><div class="muted">Memuat daftar buku...</div></div>
        </div>
      </main>

      <aside class="right">
        <div class="profile">
          <div style="display:flex;align-items:center;gap:12px;">
            <div class="avatar"></div>
            <div>
              <div class="name" id="welcomeName">Selamat Datang</div>
              <div class="sub" id="welcomeSub">Tamu</div>
            </div>
          </div>
          <div class="chip">JWT</div>
        </div>
        <div class="panel">
          <h4>Tips</h4>
          <div class="muted">Gunakan filter untuk mempersempit hasil pencarian.</div>
        </div>
      </aside>
    </div>

    <div class="modal" id="modalBorrow">
      <div class="box">
        <div class="head">
          <div class="h">Konfirmasi Peminjaman</div>
          <button class="btn ghost" id="closeBorrow" type="button">Tutup</button>
        </div>
        <div class="body">
          <div>
            <label>ISBN</label>
            <input id="mIsbn" readonly />
          </div>
          <div>
            <label>Tanggal Pinjam</label>
            <input id="mTglPinjam" type="date" />
          </div>
          <div>
            <label>Tanggal Kembali</label>
            <input id="mTglKembali" type="date" />
          </div>
        </div>
        <div class="foot">
          <button class="btn ghost" id="cancelBorrow" type="button">Batal</button>
          <button class="btn" id="saveBorrow" type="button">Pinjam</button>
        </div>
      </div>
    </div>

    <script>
      const storageKey = 'pinjambuku.jwt';
      function getToken() { return localStorage.getItem(storageKey) || ''; }
      function clearToken() { localStorage.removeItem(storageKey); }

      async function api(path, { method='GET', body=null, query=null }={}) {
        const token = getToken();
        let url = path;
        if (query) {
          const p = new URLSearchParams();
          Object.keys(query).forEach(k => { const v=query[k]; if (v!==undefined&&v!==null&&v!=='') p.append(k,String(v)); });
          const qs = p.toString(); if (qs) url += (url.includes('?')?'&':'?') + qs;
        }
        const headers = { 'Accept': 'application/json' };
        if (token) headers['Authorization'] = 'Bearer ' + token;
        if (body) headers['Content-Type'] = 'application/json';
        const res = await fetch(url, { method, headers, body: body ? JSON.stringify(body) : null });
        const payload = await res.json().catch(()=>null);
        if (!res.ok) { const e = new Error((payload && (payload.message || JSON.stringify(payload.errors))) || 'Request failed'); e.status=res.status; e.payload=payload; throw e; }
        return payload;
      }

      async function loadPublishers() {
        try {
          const res = await api('/api/user/publishers', { query: { per_page: 100 } });
          const sel = document.getElementById('filterPenerbit');
          (res.data || []).forEach(p => { const o=document.createElement('option'); o.value=p.id_penerbit; o.textContent=`${p.nama} (#${p.id_penerbit})`; sel.appendChild(o); });
        } catch {}
      }

      async function search() {
        const q = document.getElementById('q').value.trim();
        const id_penerbit = document.getElementById('filterPenerbit').value;
        const kategori = document.getElementById('filterKategori').value.trim();
        const res = await api('/api/user/books', { query: { q, kategori, id_penerbit, per_page: 10 } });
        const list = document.getElementById('bookList');
        list.innerHTML = '';
        if (!res.data || !res.data.length) { list.innerHTML = '<div class="muted">Tidak ada hasil.</div>'; return; }
        res.data.forEach(b => {
          const div = document.createElement('div');
          div.className = 'item';
          div.innerHTML = `
            <div>
              <div style="font-weight:800">${b.judul}</div>
              <div class="muted">${b.isbn} • ${b.kategori || '-'} ${b.penerbit ? '• ' + b.penerbit.nama : ''} ${b.available ? '• Tersedia' : '• Dipinjam'}</div>
            </div>
            <div>${b.available ? `<button class="btn sm" data-isbn="${b.isbn}">Pinjam</button>` : `<button class="btn sm disabled" disabled>Dipinjam</button>`}</div>
          `;
          list.appendChild(div);
        });
      }

      function openBorrowModal(isbn) {
        const modal = document.getElementById('modalBorrow');
        const today = new Date(); const fmt = d => d.toISOString().slice(0,10);
        modal.querySelector('#mIsbn').value = isbn;
        modal.querySelector('#mTglPinjam').value = fmt(today);
        modal.querySelector('#mTglKembali').value = fmt(new Date(today.getTime() + 7*24*3600*1000));
        modal.style.display = 'flex';
      }

      function closeBorrowModal() {
        document.getElementById('modalBorrow').style.display = 'none';
      }

      async function saveBorrow() {
        const isbn = document.getElementById('mIsbn').value;
        const tanggal_pinjam = document.getElementById('mTglPinjam').value;
        const tanggal_kembali = document.getElementById('mTglKembali').value;
        await api('/api/user/borrow', { method: 'POST', body: { isbn, tanggal_pinjam, tanggal_kembali } });
        closeBorrowModal();
        alert('Berhasil membuat peminjaman.');
        await search();
      }

      function bind() {
        document.getElementById('logoutBtn').addEventListener('click', () => { clearToken(); location.href = '/login'; });
        document.getElementById('searchBtn').addEventListener('click', search);
        document.getElementById('q').addEventListener('keydown', e => { if (e.key === 'Enter') search(); });
        document.getElementById('bookList').addEventListener('click', (e) => {
          const btn = e.target.closest('button[data-isbn]'); if (!btn) return; openBorrowModal(btn.dataset.isbn);
        });
        document.getElementById('closeBorrow').addEventListener('click', closeBorrowModal);
        document.getElementById('cancelBorrow').addEventListener('click', closeBorrowModal);
        document.getElementById('saveBorrow').addEventListener('click', async () => { try { await saveBorrow(); } catch (e) { alert('Gagal meminjam: ' + e.message); } });
        document.getElementById('modalBorrow').addEventListener('click', (e) => { if (e.target.id === 'modalBorrow') closeBorrowModal(); });
      }

      async function boot() {
        const token = getToken();
        const logoutBtn = document.getElementById('logoutBtn');
        if (!token) { logoutBtn.textContent='Login'; logoutBtn.onclick=()=>location.href='/login'; }
        try {
          const me = await api('/api/me');
          const role = me && me.data ? me.data.role : null;
          const nm = me && me.data ? me.data.name : 'Pengguna';
          document.getElementById('welcomeName').textContent = 'Selamat Datang, ' + nm;
          document.getElementById('welcomeSub').textContent = role ? role : '';
          if (role !== 'user') { location.href = '/login'; return; }
          await loadPublishers();
          await search();
        } catch (e) {
          location.href = '/login';
        }
      }
      bind();
      boot();
    </script>
  </body>
</html>

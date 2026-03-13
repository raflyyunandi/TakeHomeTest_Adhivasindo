<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name') }} - Dashboard</title>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
        <style>
            :root { --bg: #f5f7fb; --panel: #ffffff; --text: #0f172a; --muted: #64748b; --border: #e2e8f0; --brand: #6d57ff; --brand2: #ffcc66; --shadow: 0 10px 30px rgba(15, 23, 42, 0.08); }
            * { box-sizing: border-box; }
            body { margin: 0; font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; background: var(--bg); color: var(--text); }
            .app { display: grid; grid-template-columns: 260px 1fr 340px; min-height: 100vh; gap: 24px; padding: 20px; }
            .sidebar, .main, .right { background: var(--panel); border-radius: 18px; box-shadow: var(--shadow); border: 1px solid var(--border); }
            .sidebar { padding: 18px; }
            .brand { display: flex; align-items: center; gap: 10px; padding: 8px 10px 16px; border-bottom: 1px solid var(--border); }
            .logo { width: 34px; height: 34px; border-radius: 10px; background: linear-gradient(135deg, var(--brand), #9b8bff); }
            .brand h1 { font-size: 14px; margin: 0; letter-spacing: 0.2px; }
            .brand p { margin: 2px 0 0; font-size: 12px; color: var(--muted); }
            .nav { margin-top: 14px; display: grid; gap: 6px; }
            .nav a { display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 12px; text-decoration: none; color: var(--text); font-weight: 600; font-size: 13px; }
            .nav a .dot { width: 10px; height: 10px; border-radius: 3px; background: #cbd5e1; }
            .nav a.active { background: rgba(109, 87, 255, 0.12); }
            .nav a.active .dot { background: var(--brand); }
            .nav a.muted { color: var(--muted); font-weight: 600; }
            .nav-sep { margin: 14px 0 8px; font-size: 11px; color: var(--muted); padding: 0 10px; letter-spacing: 0.8px; text-transform: uppercase; }
            .logout { margin-top: 12px; padding: 10px 12px; border-radius: 12px; border: 1px dashed var(--border); color: var(--muted); font-weight: 600; font-size: 13px; }
            .main { padding: 18px; }
            .topbar { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding-bottom: 14px; border-bottom: 1px solid var(--border); }
            .topbar .title { font-size: 14px; font-weight: 700; letter-spacing: 0.4px; color: #334155; }
            .search { display: flex; align-items: center; gap: 10px; background: #f1f5f9; padding: 10px 12px; border-radius: 14px; border: 1px solid #e5eaf2; width: min(520px, 100%); }
            .search input { border: 0; outline: 0; background: transparent; width: 100%; font-size: 13px; }
            .chip { font-size: 12px; color: var(--muted); border: 1px solid var(--border); padding: 8px 10px; border-radius: 12px; background: #ffffff; }
            .hero { margin-top: 16px; border-radius: 18px; padding: 18px; background: linear-gradient(135deg, #6d57ff, #8b7cff); color: #ffffff; display: flex; align-items: center; justify-content: space-between; gap: 16px; }
            .hero h2 { margin: 0 0 6px; font-size: 18px; }
            .hero p { margin: 0; font-size: 13px; opacity: 0.9; max-width: 520px; }
            .hero .btn { background: #ffffff; color: #1f2937; border: 0; padding: 10px 14px; border-radius: 12px; font-weight: 700; font-size: 13px; cursor: pointer; }
            .section-title { margin: 16px 4px 10px; font-size: 12px; letter-spacing: 0.9px; text-transform: uppercase; color: var(--muted); }
            .cards { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; }
            .card { border: 1px solid var(--border); border-radius: 16px; padding: 14px; background: #ffffff; }
            .card .kicker { font-size: 11px; color: var(--muted); letter-spacing: 0.6px; text-transform: uppercase; }
            .card h3 { margin: 8px 0 8px; font-size: 14px; }
            .card p { margin: 0; font-size: 12px; color: #475569; line-height: 1.5; }
            .card .tag { display: inline-flex; margin-top: 10px; padding: 6px 10px; border-radius: 999px; font-size: 11px; font-weight: 700; }
            .tag.yellow { background: rgba(255, 204, 102, 0.35); color: #8a5b00; }
            .tag.purple { background: rgba(109, 87, 255, 0.14); color: #4c3cff; }
            .tag.green { background: rgba(16, 185, 129, 0.14); color: #047857; }
            .table { margin-top: 12px; border: 1px solid var(--border); border-radius: 16px; overflow: hidden; }
            table { width: 100%; border-collapse: collapse; }
            th, td { padding: 12px 14px; font-size: 12px; text-align: left; border-bottom: 1px solid var(--border); }
            th { background: #f8fafc; color: #475569; font-weight: 800; letter-spacing: 0.5px; text-transform: uppercase; font-size: 11px; }
            tr:last-child td { border-bottom: 0; }
            .user-area { margin-top: 16px; border: 1px solid var(--border); border-radius: 16px; padding: 16px; background: #ffffff; }
            .row { display:flex; align-items:center; gap: 10px; flex-wrap: wrap; }
            .row input, .row button, .row select { padding: 10px 12px; border-radius: 12px; border: 1px solid var(--border); font-size: 13px; }
            .row button { background: var(--brand); color: #ffffff; border: 0; font-weight: 800; cursor: pointer; }
            .row .btn-outline { background: #ffffff; color: #1f2937; border: 1px solid var(--border); }
            .btn.sm { padding: 8px 10px; border-radius: 10px; font-size: 12px; }
            .btn.disabled, .btn:disabled { background: #e2e8f0; color: #64748b; border-color: #e2e8f0; cursor: not-allowed; }
            .list { margin-top: 12px; display: grid; gap: 10px; }
            .item { display:flex; align-items:center; justify-content: space-between; gap: 10px; border: 1px solid var(--border); border-radius: 12px; padding: 10px 12px; background: #ffffff; }
            .muted { color: var(--muted); }
            .modal { position: fixed; inset: 0; background: rgba(15, 23, 42, 0.45); display:none; align-items:center; justify-content:center; padding: 18px; z-index: 50; }
            .modal .box { width: min(520px, 100%); background: #ffffff; border-radius: 18px; border: 1px solid var(--border); box-shadow: var(--shadow); overflow:hidden; }
            .modal .head { display:flex; align-items:center; justify-content: space-between; padding: 14px 16px; border-bottom: 1px solid var(--border); }
            .modal .head .h { font-weight: 900; font-size: 13px; }
            .modal .body { padding: 16px; display:grid; gap: 10px; }
            .modal .body label { display:block; font-size: 12px; font-weight: 800; color: #334155; margin-bottom: 6px; }
            .modal .body input { width: 100%; padding: 10px 10px; border-radius: 12px; border: 1px solid var(--border); outline: none; font-size: 13px; background: #ffffff; }
            .modal .foot { display:flex; gap: 10px; justify-content: flex-end; padding: 14px 16px; border-top: 1px solid var(--border); background: #f8fafc; }
            .right { padding: 18px; display: grid; grid-template-rows: auto auto 1fr; gap: 12px; }
            .profile { display: flex; align-items: center; justify-content: space-between; gap: 10px; border-bottom: 1px solid var(--border); padding-bottom: 12px; }
            .avatar { width: 44px; height: 44px; border-radius: 14px; background: linear-gradient(135deg, #0ea5e9, #22c55e); }
            .profile .name { font-weight: 800; font-size: 13px; }
            .profile .sub { font-size: 12px; color: var(--muted); }
            .panel { border: 1px solid var(--border); border-radius: 16px; padding: 14px; background: #ffffff; }
            .panel h4 { margin: 0 0 10px; font-size: 12px; letter-spacing: 0.9px; text-transform: uppercase; color: var(--muted); }
            .schedule { display: grid; gap: 8px; }
            .schedule .item { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 10px 12px; border-radius: 14px; background: #f8fafc; border: 1px solid #eef2f7; }
            .schedule .item .left { display: flex; align-items: center; gap: 10px; }
            .schedule .item .swatch { width: 14px; height: 14px; border-radius: 5px; }
            .swatch.purple { background: #6d57ff; }
            .swatch.yellow { background: #ffcc66; }
            .swatch.blue { background: #38bdf8; }
            .schedule .item .label { font-weight: 700; font-size: 12px; }
            .schedule .item .time { font-size: 11px; color: var(--muted); }
            @media (max-width: 1200px) { .app { grid-template-columns: 240px 1fr; } .right { display: none; } }
            @media (max-width: 860px) { .app { grid-template-columns: 1fr; } .sidebar { order: 2; } .cards { grid-template-columns: 1fr; } .topbar { flex-direction: column; align-items: stretch; } }
        </style>
    </head>
    <body>
        <div class="app">
            <aside class="sidebar">
                <div class="brand">
                    <div class="logo"></div>
                    <div>
                        <h1>Aplikasi Pinjam Buku</h1>
                        <p>Learning Management Style UI</p>
                    </div>
                </div>
                <div class="nav">
                    <a class="active" href="/"><span class="dot"></span>Dashboard</a>
                    <a class="muted" href="#pinjaman-saya"><span class="dot"></span>Pinjaman Saya</a>
                </div>
                <div class="nav-sep">Profile</div>
                <div class="nav">
                    <a class="muted" href="#"><span class="dot"></span>Settings</a>
                    <a class="muted" href="#"><span class="dot"></span>Calendar</a>
                </div>
                <button class="logout" id="logoutBtn" type="button">Log Out</button>
            </aside>

            <main class="main">
                <div class="topbar">
                    <div class="title">LEARNING MANAGEMENT SYSTEM</div>
                    <div class="search">
                        <span style="color:#94a3b8;font-weight:800;">⌕</span>
                        <input type="text" placeholder="Search books, readers, loans..." />
                    </div>
                    <div class="chip">API: /api</div>
                </div>

                <div class="hero">
                    <div>
                        <h2>Manajemen Peminjaman Buku</h2>
                        <p>Contoh UI dashboard untuk aplikasi pinjam buku. Backend tersedia via REST API dengan JWT (register, login, CRUD + search + pagination).</p>
                    </div>
                    <a class="btn" href="#pinjam" style="display:inline-flex; align-items:center; text-decoration:none;">Mulai</a>
                </div>

                <div id="borrowActions" class="user-area" name="pinjam" style="scroll-margin-top: 80px;">
                    <div class="muted">Memuat...</div>
                </div>
                <div id="loanActions" class="user-area">
                    <div class="muted">Memuat...</div>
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
                    <h4>Jadwal</h4>
                    <div class="schedule">
                        <div class="item">
                            <div class="left">
                                <div class="swatch purple"></div>
                                <div>
                                    <div class="label">Input Buku Baru</div>
                                    <div class="time">09:00 - 10:00</div>
                                </div>
                            </div>
                            <div class="time">Mon</div>
                        </div>
                        <div class="item">
                            <div class="left">
                                <div class="swatch yellow"></div>
                                <div>
                                    <div class="label">Verifikasi Peminjaman</div>
                                    <div class="time">10:00 - 11:00</div>
                                </div>
                            </div>
                            <div class="time">Tue</div>
                        </div>
                        <div class="item">
                            <div class="left">
                                <div class="swatch blue"></div>
                                <div>
                                    <div class="label">Rekap Laporan</div>
                                    <div class="time">15:00 - 16:00</div>
                                </div>
                            </div>
                            <div class="time">Fri</div>
                        </div>
                    </div>
                </div>

                <div class="panel" style="display:flex;align-items:center;justify-content:center;min-height: 240px;background: linear-gradient(135deg, rgba(109,87,255,0.08), rgba(34,197,94,0.08));">
                    <div style="text-align:center; max-width: 240px;">
                        <div style="font-weight:900;font-size:13px;margin-bottom:6px;">API Ready</div>
                        <div style="color: var(--muted); font-size: 12px; line-height: 1.55;">Gunakan token Bearer dari /api/auth/login untuk akses endpoint content management.</div>
                    </div>
                </div>
            </aside>
        </div>
        <script>
            const storageKey = 'pinjambuku.jwt';
            function getToken() { return localStorage.getItem(storageKey) || ''; }
            function clearToken() { localStorage.removeItem(storageKey); }

            async function api(path, { method = 'GET', body = null, query = null } = {}) {
                const token = getToken();
                let url = path;
                if (query) {
                    const params = new URLSearchParams();
                    Object.keys(query).forEach((k) => {
                        const v = query[k];
                        if (v !== undefined && v !== null && v !== '') params.append(k, String(v));
                    });
                    const qs = params.toString();
                    if (qs) url += (url.includes('?') ? '&' : '?') + qs;
                }
                const headers = { 'Accept': 'application/json' };
                if (token) headers['Authorization'] = 'Bearer ' + token;
                if (body) headers['Content-Type'] = 'application/json';
                const res = await fetch(url, { method, headers, body: body ? JSON.stringify(body) : null });
                const payload = await res.json().catch(() => null);
                if (!res.ok) {
                    const msg = (payload && (payload.message || JSON.stringify(payload.errors))) || 'Request failed';
                    const e = new Error(msg); e.status = res.status; e.payload = payload; throw e;
                }
                return payload;
            }

            function renderLoggedOut() {
                const borrow = document.getElementById('borrowActions');
                const loans = document.getElementById('loanActions');
                borrow.innerHTML = `
                    <div class="row">
                        <a class="btn" href="/login" style="text-decoration:none;">Login</a>
                        <a class="btn" href="/register" style="text-decoration:none; background:#ffffff; color:#1f2937; border:1px solid var(--border);">Register</a>
                    </div>
                    <div class="muted">Silakan login sebagai user untuk meminjam buku, atau admin untuk mengelola.</div>
                `;
                loans.innerHTML = `<div class="muted">Login untuk melihat daftar pinjaman.</div>`;
            }

            function renderAdmin() {
                const borrow = document.getElementById('borrowActions');
                const loans = document.getElementById('loanActions');
                borrow.innerHTML = `
                    <div class="row">
                        <a class="btn" href="/admin" style="text-decoration:none;">Buka Admin Panel</a>
                        <button class="btn" id="logoutBtn2">Log Out</button>
                    </div>
                    <div class="muted">Akses penuh untuk mengelola master dan transaksi.</div>
                `;
                document.getElementById('logoutBtn2').addEventListener('click', () => { clearToken(); location.href = '/login'; });
                loans.innerHTML = `<div class="muted">Admin tidak memiliki daftar pinjaman pribadi.</div>`;
            }

            function renderUser() {
                const borrow = document.getElementById('borrowActions');
                const loans = document.getElementById('loanActions');
                borrow.innerHTML = `
                    <div style="font-weight:800; margin-bottom:8px;" id="pinjam">Pinjam Buku</div>
                    <div class="row">
                        <input id="q" placeholder="Cari judul / kategori / ISBN..." />
                        <select id="filterPenerbit" style="min-width:160px"><option value="">Semua Penerbit</option></select>
                        <input id="filterKategori" placeholder="Filter Kategori" />
                        <button id="searchBtn">Cari</button>
                    </div>
                    <div class="list" id="bookList"><div class="muted">Memuat daftar buku...</div></div>
                `;
                loans.innerHTML = `
                    <div style="font-weight:800; margin-bottom:8px;" id="pinjaman-saya">Pinjaman Saya</div>
                    <div class="row"><button id="refreshLoans" class="btn">Refresh Pinjaman</button></div>
                    <div class="list" id="loanList"><div class="muted">Memuat...</div></div>
                `;
                const today = new Date();
                const fmt = (d) => d.toISOString().slice(0,10);

                async function loadPublishers() {
                    try {
                        const res = await api('/api/penerbit', { query: { per_page: 100 } });
                        const sel = document.getElementById('filterPenerbit');
                        (res.data || []).forEach(p => {
                            const o = document.createElement('option'); o.value = p.id_penerbit; o.textContent = `${p.nama} (#${p.id_penerbit})`;
                            sel.appendChild(o);
                        });
                    } catch {}
                }
                async function search() {
                    const q = document.getElementById('q').value.trim();
                    const id_penerbit = document.getElementById('filterPenerbit').value;
                    const kategori = document.getElementById('filterKategori').value.trim();
                    const res = await api('/api/user/books', { query: { q, kategori, id_penerbit, per_page: 10 } });
                    const list = document.getElementById('bookList');
                    list.innerHTML = '';
                    if (!res.data || !res.data.length) {
                        list.innerHTML = '<div class="muted">Tidak ada hasil.</div>';
                        return;
                    }
                    res.data.forEach((b) => {
                        const div = document.createElement('div');
                        div.className = 'item';
                        div.innerHTML = `
                            <div>
                                <div style="font-weight:800">${b.judul}</div>
                                <div class="muted">${b.isbn} • ${b.kategori || '-'} ${b.penerbit ? '• ' + b.penerbit.nama : ''} ${b.available ? '• Tersedia' : '• Dipinjam'}</div>
                            </div>
                            <div>
                                ${b.available ? `<button class="btn sm" data-isbn="${b.isbn}">Pinjam</button>` : `<button class="btn sm disabled" disabled>Dipinjam</button>`}
                            </div>
                        `;
                        list.appendChild(div);
                    });
                }

                function openBorrowModal(isbn) {
                    let modal = document.getElementById('modalBorrow');
                    if (!modal) {
                        modal = document.createElement('div');
                        modal.className = 'modal';
                        modal.id = 'modalBorrow';
                        modal.innerHTML = `
                          <div class="box">
                            <div class="head">
                              <div class="h">Konfirmasi Peminjaman</div>
                              <button class="btn" id="closeBorrow">Tutup</button>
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
                              <button class="btn" id="saveBorrow">Pinjam</button>
                            </div>
                          </div>`;
                        document.body.appendChild(modal);
                        modal.addEventListener('click', (e) => { if (e.target.id === 'modalBorrow') modal.style.display='none'; });
                        modal.querySelector('#closeBorrow').addEventListener('click', () => { modal.style.display='none'; });
                    }
                    const todayStr = fmt(new Date());
                    const nextStr = fmt(new Date(Date.now() + 7*24*3600*1000));
                    modal.querySelector('#mIsbn').value = isbn;
                    modal.querySelector('#mTglPinjam').value = todayStr;
                    modal.querySelector('#mTglKembali').value = nextStr;
                    modal.style.display = 'flex';
                    const save = modal.querySelector('#saveBorrow');
                    save.onclick = async () => {
                        const tanggal_pinjam = modal.querySelector('#mTglPinjam').value;
                        const tanggal_kembali = modal.querySelector('#mTglKembali').value;
                        try {
                            await api('/api/user/borrow', { method: 'POST', body: { isbn, tanggal_pinjam, tanggal_kembali } });
                            alert('Berhasil membuat peminjaman.');
                            modal.style.display='none';
                            await loadLoans();
                            await search();
                        } catch (e) {
                            alert('Gagal meminjam: ' + e.message);
                        }
                    };
                }

                async function loadLoans() {
                    const res = await api('/api/user/loans', { query: { per_page: 50 } });
                    const list = document.getElementById('loanList');
                    list.innerHTML = '';
                    if (!res.data || !res.data.length) {
                        list.innerHTML = '<div class="muted">Belum ada peminjaman.</div>';
                        return;
                    }
                    res.data.forEach((p) => {
                        const selesai = p.tanggal_kembali ? ' • <span style="color:#10b981;font-weight:800;">Selesai</span>' : ' • <span style="color:#f59e0b;font-weight:800;">Aktif</span>';
                        const div = document.createElement('div');
                        div.className = 'item';
                        div.innerHTML = `
                            <div>
                                <div style="font-weight:800">${p.buku ? p.buku.judul : p.isbn}${selesai}</div>
                                <div class="muted">${p.isbn} • Pinjam: ${p.tanggal_pinjam} ${p.tanggal_kembali ? ' • Kembali: ' + p.tanggal_kembali : ''}</div>
                            </div>
                            <div></div>
                        `;
                        list.appendChild(div);
                    });
                }

                document.getElementById('searchBtn').addEventListener('click', search);
                document.getElementById('q').addEventListener('keydown', (e) => { if (e.key === 'Enter') search(); });
                document.getElementById('loanActions').addEventListener('click', (e) => {
                    const btn = e.target.closest('#refreshLoans'); if (!btn) return;
                    loadLoans();
                });
                document.getElementById('bookList').addEventListener('click', (e) => {
                    const btn = e.target.closest('button[data-isbn]'); if (!btn) return;
                    openBorrowModal(btn.dataset.isbn);
                });
                loadPublishers().then(search);
                loadLoans();
            }

            async function boot() {
                const token = getToken();
                const logoutBtn = document.getElementById('logoutBtn');
                if (!token) {
                    renderLoggedOut();
                    document.getElementById('welcomeName').textContent = 'Selamat Datang';
                    document.getElementById('welcomeSub').textContent = 'Tamu';
                    if (logoutBtn) { logoutBtn.textContent = 'Login'; logoutBtn.onclick = () => location.href = '/login'; }
                    return;
                }
                try {
                    const me = await api('/api/me');
                    const role = me && me.data ? me.data.role : null;
                    const nm = me && me.data ? me.data.name : 'Pengguna';
                    document.getElementById('welcomeName').textContent = 'Selamat Datang, ' + nm;
                    document.getElementById('welcomeSub').textContent = role ? role : '';
                    if (logoutBtn) { logoutBtn.textContent = 'Log Out'; logoutBtn.onclick = () => { clearToken(); location.href = '/login'; }; }
                    if (role === 'admin') renderAdmin();
                    else if (role === 'user') renderUser();
                    else renderLoggedOut();
                } catch (e) {
                    renderLoggedOut();
                    if (logoutBtn) { logoutBtn.textContent = 'Login'; logoutBtn.onclick = () => location.href = '/login'; }
                }
            }
            boot();
        </script>
    </body>
</html>

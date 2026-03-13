<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name') }} - Admin</title>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
        <style>
            :root { --bg: #f5f7fb; --panel: #ffffff; --text: #0f172a; --muted: #64748b; --border: #e2e8f0; --brand: #6d57ff; --shadow: 0 10px 30px rgba(15, 23, 42, 0.08); --danger: #ef4444; --ok: #22c55e; }
            * { box-sizing: border-box; }
            body { margin: 0; font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; background: var(--bg); color: var(--text); }
            .app { display: grid; grid-template-columns: 260px 1fr; min-height: 100vh; gap: 24px; padding: 20px; }
            .sidebar, .main { background: var(--panel); border-radius: 18px; box-shadow: var(--shadow); border: 1px solid var(--border); }
            .sidebar { padding: 18px; }
            .brand { display: flex; align-items: center; gap: 10px; padding: 8px 10px 16px; border-bottom: 1px solid var(--border); }
            .logo { width: 34px; height: 34px; border-radius: 10px; background: linear-gradient(135deg, var(--brand), #9b8bff); }
            .brand h1 { font-size: 14px; margin: 0; letter-spacing: 0.2px; }
            .brand p { margin: 2px 0 0; font-size: 12px; color: var(--muted); }
            .nav { margin-top: 14px; display: grid; gap: 6px; }
            .nav button { display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 12px; text-decoration: none; color: var(--text); font-weight: 700; font-size: 13px; border: 0; background: transparent; cursor: pointer; text-align: left; }
            .nav button .dot { width: 10px; height: 10px; border-radius: 3px; background: #cbd5e1; }
            .nav button.active { background: rgba(109, 87, 255, 0.12); }
            .nav button.active .dot { background: var(--brand); }
            .nav-sep { margin: 14px 0 8px; font-size: 11px; color: var(--muted); padding: 0 10px; letter-spacing: 0.8px; text-transform: uppercase; }
            .logout { margin-top: 12px; padding: 10px 12px; border-radius: 12px; border: 1px dashed var(--border); color: var(--muted); font-weight: 700; font-size: 13px; background: transparent; cursor: pointer; width: 100%; text-align: left; }
            .main { padding: 18px; display: grid; grid-template-rows: auto auto 1fr; gap: 14px; }
            .topbar { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding-bottom: 14px; border-bottom: 1px solid var(--border); }
            .topbar .title { font-size: 14px; font-weight: 800; letter-spacing: 0.4px; color: #334155; }
            .right { display:flex; align-items:center; gap: 10px; }
            .chip { font-size: 12px; color: var(--muted); border: 1px solid var(--border); padding: 8px 10px; border-radius: 12px; background: #ffffff; }
            .search { display: flex; align-items: center; gap: 10px; background: #f1f5f9; padding: 10px 12px; border-radius: 14px; border: 1px solid #e5eaf2; width: min(520px, 100%); }
            .search input { border: 0; outline: 0; background: transparent; width: 100%; font-size: 13px; }
            .toolbar { display:flex; align-items:center; justify-content: space-between; gap: 10px; }
            .toolbar .left { display:flex; align-items:center; gap: 10px; }
            .btn { background: var(--brand); color: #ffffff; border: 0; padding: 10px 12px; border-radius: 12px; font-weight: 800; font-size: 12px; cursor: pointer; }
            .btn.ghost { background: #ffffff; color: #1f2937; border: 1px solid var(--border); }
            .btn.danger { background: var(--danger); }
            .content { border: 1px solid var(--border); border-radius: 16px; overflow: hidden; background: #ffffff; }
            table { width: 100%; border-collapse: collapse; }
            th, td { padding: 12px 14px; font-size: 12px; text-align: left; border-bottom: 1px solid var(--border); vertical-align: top; }
            th { background: #f8fafc; color: #475569; font-weight: 900; letter-spacing: 0.5px; text-transform: uppercase; font-size: 11px; }
            tr:last-child td { border-bottom: 0; }
            .actions { display:flex; gap: 8px; }
            .muted { color: var(--muted); }
            .pagination { display:flex; align-items:center; justify-content: space-between; gap: 10px; padding: 12px 14px; border-top: 1px solid var(--border); background: #ffffff; }
            .pagination .pager { display:flex; gap: 8px; }
            .pagination button { padding: 8px 10px; border-radius: 10px; border: 1px solid var(--border); background: #ffffff; cursor: pointer; font-weight: 800; font-size: 12px; }
            .pagination button:disabled { opacity: 0.5; cursor: not-allowed; }
            .toast { position: fixed; right: 18px; bottom: 18px; background: #0f172a; color: #ffffff; padding: 10px 12px; border-radius: 14px; font-size: 12px; display:none; max-width: 320px; }
            .modal { position: fixed; inset: 0; background: rgba(15, 23, 42, 0.45); display:none; align-items:center; justify-content:center; padding: 18px; }
            .modal .box { width: min(680px, 100%); background: #ffffff; border-radius: 18px; border: 1px solid var(--border); box-shadow: var(--shadow); overflow:hidden; }
            .modal .head { display:flex; align-items:center; justify-content: space-between; padding: 14px 16px; border-bottom: 1px solid var(--border); }
            .modal .head .h { font-weight: 900; font-size: 13px; }
            .modal .body { padding: 16px; display:grid; grid-template-columns: 1fr 1fr; gap: 12px; }
            .modal .body .full { grid-column: 1 / -1; }
            label { display:block; font-size: 12px; font-weight: 800; color: #334155; margin-bottom: 6px; }
            input, select, textarea { width: 100%; padding: 10px 10px; border-radius: 12px; border: 1px solid var(--border); outline: none; font-size: 13px; background: #ffffff; }
            textarea { min-height: 88px; resize: vertical; }
            .modal .foot { display:flex; gap: 10px; justify-content: flex-end; padding: 14px 16px; border-top: 1px solid var(--border); background: #f8fafc; }
            @media (max-width: 860px) { .app { grid-template-columns: 1fr; } .modal .body { grid-template-columns: 1fr; } }
        </style>
    </head>
    <body>
        <div class="app">
            <aside class="sidebar">
                <div class="brand">
                    <div class="logo"></div>
                    <div>
                        <h1>Aplikasi Pinjam Buku</h1>
                        <p>Admin Panel</p>
                    </div>
                </div>
                <div class="nav" id="nav">
                    <button type="button" data-page="buku" class="active"><span class="dot"></span>Buku</button>
                    <button type="button" data-page="penerbit"><span class="dot"></span>Penerbit</button>
                    <button type="button" data-page="pembaca"><span class="dot"></span>Pembaca</button>
                    <button type="button" data-page="peminjaman"><span class="dot"></span>Peminjaman</button>
                </div>
                <div class="nav-sep">Akun</div>
                <button type="button" class="logout" id="logoutBtn">Log Out</button>
            </aside>

            <main class="main">
                <div class="topbar">
                    <div class="title">LEARNING MANAGEMENT SYSTEM</div>
                    <div class="right">
                        <div class="chip" id="userChip">JWT</div>
                    </div>
                </div>

                <div class="toolbar">
                    <div class="left">
                        <div class="search">
                            <span style="color:#94a3b8;font-weight:900;">⌕</span>
                            <input id="searchInput" type="text" placeholder="Search..." />
                        </div>
                        <select id="perPageSelect" style="width: 120px;">
                            <option value="10">10 / page</option>
                            <option value="20">20 / page</option>
                            <option value="50">50 / page</option>
                            <option value="100">100 / page</option>
                        </select>
                        <button type="button" class="btn ghost" id="refreshBtn">Refresh</button>
                    </div>
                    <div class="right">
                        <button type="button" class="btn" id="createBtn">Tambah</button>
                    </div>
                </div>

                <div class="content">
                    <table>
                        <thead>
                            <tr id="tableHeadRow"></tr>
                        </thead>
                        <tbody id="tableBody"></tbody>
                    </table>
                    <div class="pagination">
                        <div class="muted" id="pageMeta">-</div>
                        <div class="pager">
                            <button type="button" id="prevBtn">Prev</button>
                            <button type="button" id="nextBtn">Next</button>
                        </div>
                    </div>
                </div>
            </main>
        </div>

        <div class="modal" id="modal">
            <div class="box">
                <div class="head">
                    <div class="h" id="modalTitle">Form</div>
                    <button type="button" class="btn ghost" id="closeModalBtn">Tutup</button>
                </div>
                <form id="modalForm">
                    <div class="body" id="modalBody"></div>
                    <div class="foot">
                        <button type="button" class="btn ghost" id="cancelBtn">Batal</button>
                        <button type="submit" class="btn" id="saveBtn">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="toast" id="toast"></div>

        <script>
            const storageKey = 'pinjambuku.jwt';
            function getToken() { return localStorage.getItem(storageKey) || ''; }
            function setToken(token) { localStorage.setItem(storageKey, token); }
            function clearToken() { localStorage.removeItem(storageKey); }

            function toast(message) {
                const el = document.getElementById('toast');
                el.textContent = message;
                el.style.display = 'block';
                clearTimeout(el._t);
                el._t = setTimeout(() => { el.style.display = 'none'; }, 2400);
            }

            async function api(path, { method = 'GET', body = null, query = null } = {}) {
                const token = getToken();
                if (!token) throw new Error('NO_TOKEN');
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
                const res = await fetch(url, {
                    method,
                    headers: {
                        'Content-Type': 'application/json',
                        'Authorization': 'Bearer ' + token,
                    },
                    body: body ? JSON.stringify(body) : null,
                });
                const payload = await res.json().catch(() => null);
                if (!res.ok) {
                    const msg = payload && (payload.message || (payload.errors ? JSON.stringify(payload.errors) : null));
                    const e = new Error(msg || 'Request failed');
                    e.status = res.status;
                    e.payload = payload;
                    throw e;
                }
                return payload;
            }

            const pages = {
                penerbit: {
                    title: 'Penerbit',
                    endpoint: '/api/penerbit',
                    idKey: 'id_penerbit',
                    columns: [
                        { key: 'id_penerbit', label: 'ID' },
                        { key: 'nama', label: 'Nama' },
                        { key: 'tahun_terbit', label: 'Tahun' },
                    ],
                    form: async (data = {}) => ([
                        { name: 'nama', label: 'Nama', type: 'text', value: data.nama || '', required: true, full: true },
                        { name: 'tahun_terbit', label: 'Tahun Terbit', type: 'number', value: data.tahun_terbit ?? '', required: false },
                    ]),
                },
                buku: {
                    title: 'Buku',
                    endpoint: '/api/buku',
                    idKey: 'isbn',
                    columns: [
                        { key: 'isbn', label: 'ISBN' },
                        { key: 'judul', label: 'Judul' },
                        { key: 'kategori', label: 'Kategori' },
                        { key: 'harga', label: 'Harga' },
                        { key: 'penerbit', label: 'Penerbit', render: (row) => row.penerbit ? row.penerbit.nama : '-' },
                    ],
                    form: async (data = {}, mode = 'create') => {
                        const penerbit = await api('/api/penerbit', { query: { per_page: 100 } }).then(r => r.data).catch(() => []);
                        return [
                            { name: 'isbn', label: 'ISBN', type: 'text', value: data.isbn || '', required: mode === 'create', disabled: mode !== 'create' },
                            { name: 'judul', label: 'Judul', type: 'text', value: data.judul || '', required: true, full: true },
                            { name: 'edisi', label: 'Edisi', type: 'text', value: data.edisi || '' },
                            { name: 'kategori', label: 'Kategori', type: 'text', value: data.kategori || '' },
                            { name: 'harga', label: 'Harga', type: 'number', value: data.harga ?? '' },
                            { name: 'id_penerbit', label: 'Penerbit', type: 'select', value: data.id_penerbit ?? '', options: [{ value: '', label: '-' }].concat(penerbit.map(p => ({ value: String(p.id_penerbit), label: `${p.nama} (#${p.id_penerbit})` }))) },
                        ];
                    },
                },
                pembaca: {
                    title: 'Pembaca',
                    endpoint: '/api/pembaca',
                    idKey: 'id_pembaca',
                    columns: [
                        { key: 'id_pembaca', label: 'ID' },
                        { key: 'nama_depan', label: 'Nama Depan' },
                        { key: 'nama_belakang', label: 'Nama Belakang' },
                        { key: 'email', label: 'Email' },
                        { key: 'no_telepon', label: 'Telepon' },
                    ],
                    form: async (data = {}) => ([
                        { name: 'nama_depan', label: 'Nama Depan', type: 'text', value: data.nama_depan || '', required: true },
                        { name: 'nama_belakang', label: 'Nama Belakang', type: 'text', value: data.nama_belakang || '' },
                        { name: 'email', label: 'Email', type: 'email', value: data.email || '' },
                        { name: 'no_telepon', label: 'No Telepon', type: 'text', value: data.no_telepon || '' },
                        { name: 'alamat', label: 'Alamat', type: 'textarea', value: data.alamat || '', full: true },
                    ]),
                },
                peminjaman: {
                    title: 'Peminjaman',
                    endpoint: '/api/peminjaman',
                    idKey: 'id_peminjaman',
                    columns: [
                        { key: 'id_peminjaman', label: 'ID' },
                        { key: 'tanggal_pinjam', label: 'Tanggal Pinjam' },
                        { key: 'tanggal_kembali', label: 'Tanggal Kembali' },
                        { key: 'pembaca', label: 'Pembaca', render: (row) => row.pembaca ? `${row.pembaca.nama_depan} ${row.pembaca.nama_belakang || ''}`.trim() : '-' },
                        { key: 'buku', label: 'Buku', render: (row) => row.buku ? `${row.buku.judul} (${row.buku.isbn})` : '-' },
                    ],
                    form: async (data = {}) => {
                        const pembaca = await api('/api/pembaca', { query: { per_page: 100 } }).then(r => r.data).catch(() => []);
                        const buku = await api('/api/buku', { query: { per_page: 100 } }).then(r => r.data).catch(() => []);
                        return [
                            { name: 'id_pembaca', label: 'Pembaca', type: 'select', value: data.id_pembaca ?? '', required: true, options: [{ value: '', label: '-' }].concat(pembaca.map(p => ({ value: String(p.id_pembaca), label: `${p.nama_depan} ${p.nama_belakang || ''}`.trim() + ` (#${p.id_pembaca})` }))) },
                            { name: 'isbn', label: 'Buku', type: 'select', value: data.isbn ?? '', required: true, options: [{ value: '', label: '-' }].concat(buku.map(b => ({ value: String(b.isbn), label: `${b.judul} (${b.isbn})` }))) },
                            { name: 'tanggal_pinjam', label: 'Tanggal Pinjam', type: 'date', value: data.tanggal_pinjam || '', required: true },
                            { name: 'tanggal_kembali', label: 'Tanggal Kembali', type: 'date', value: data.tanggal_kembali || '' },
                        ];
                    },
                },
            };

            let state = { page: 'buku', q: '', per_page: 10, current_page: 1, last_page: 1, total: 0, rows: [] };
            let editing = null;

            function setActiveNav() {
                document.querySelectorAll('#nav button').forEach((b) => {
                    b.classList.toggle('active', b.dataset.page === state.page);
                });
            }

            function renderTable() {
                const page = pages[state.page];
                document.getElementById('searchInput').placeholder = `Search ${page.title.toLowerCase()}...`;
                document.getElementById('createBtn').textContent = `Tambah ${page.title}`;
                setActiveNav();

                const headRow = document.getElementById('tableHeadRow');
                headRow.innerHTML = '';
                page.columns.forEach((c) => {
                    const th = document.createElement('th');
                    th.textContent = c.label;
                    headRow.appendChild(th);
                });
                const thAct = document.createElement('th');
                thAct.textContent = 'Aksi';
                headRow.appendChild(thAct);

                const body = document.getElementById('tableBody');
                body.innerHTML = '';
                state.rows.forEach((row) => {
                    const tr = document.createElement('tr');
                    page.columns.forEach((c) => {
                        const td = document.createElement('td');
                        td.textContent = c.render ? c.render(row) : (row[c.key] ?? '-');
                        tr.appendChild(td);
                    });
                    const tdAct = document.createElement('td');
                    tdAct.innerHTML = `
                        <div class="actions">
                            <button type="button" class="btn ghost" data-act="edit" data-id="${row[page.idKey]}">Edit</button>
                            <button type="button" class="btn danger" data-act="del" data-id="${row[page.idKey]}">Hapus</button>
                        </div>
                    `;
                    tr.appendChild(tdAct);
                    body.appendChild(tr);
                });

                document.getElementById('pageMeta').textContent = `Page ${state.current_page} / ${state.last_page} • Total ${state.total}`;
                document.getElementById('prevBtn').disabled = state.current_page <= 1;
                document.getElementById('nextBtn').disabled = state.current_page >= state.last_page;
            }

            async function loadMe() {
                const me = await api('/api/me');
                const u = me.data;
                if (!u || u.role !== 'admin') {
                    clearToken();
                    window.location.href = '/login';
                    return;
                }
                document.getElementById('userChip').textContent = `${u.name} (${u.email}) • admin`;
            }

            async function loadList() {
                const page = pages[state.page];
                const res = await api(page.endpoint, { query: { q: state.q, per_page: state.per_page, page: state.current_page } });
                state.rows = res.data || [];
                state.current_page = res.meta ? res.meta.current_page : 1;
                state.last_page = res.meta ? res.meta.last_page : 1;
                state.total = res.meta ? res.meta.total : state.rows.length;
                renderTable();
            }

            function openModal(title) {
                document.getElementById('modalTitle').textContent = title;
                document.getElementById('modal').style.display = 'flex';
            }
            function closeModal() {
                document.getElementById('modal').style.display = 'none';
                document.getElementById('modalBody').innerHTML = '';
                editing = null;
            }

            function buildField(field) {
                const wrap = document.createElement('div');
                if (field.full) wrap.className = 'full';
                const label = document.createElement('label');
                label.textContent = field.label;
                label.htmlFor = field.name;
                wrap.appendChild(label);
                let el;
                if (field.type === 'select') {
                    el = document.createElement('select');
                    (field.options || []).forEach((o) => {
                        const opt = document.createElement('option');
                        opt.value = o.value;
                        opt.textContent = o.label;
                        if (String(o.value) === String(field.value ?? '')) opt.selected = true;
                        el.appendChild(opt);
                    });
                } else if (field.type === 'textarea') {
                    el = document.createElement('textarea');
                    el.value = field.value ?? '';
                } else {
                    el = document.createElement('input');
                    el.type = field.type || 'text';
                    el.value = field.value ?? '';
                }
                el.id = field.name;
                el.name = field.name;
                if (field.required) el.required = true;
                if (field.disabled) el.disabled = true;
                wrap.appendChild(el);
                return wrap;
            }

            function collectFormData(fields) {
                const out = {};
                fields.forEach((f) => {
                    const el = document.getElementById(f.name);
                    if (!el) return;
                    if (f.disabled) return;
                    let v = el.value;
                    if (v === '') v = null;
                    out[f.name] = v;
                });
                Object.keys(out).forEach((k) => { if (out[k] === null) delete out[k]; });
                return out;
            }

            async function openCreate() {
                const page = pages[state.page];
                const fields = await page.form({}, 'create');
                editing = { mode: 'create', fields };
                const body = document.getElementById('modalBody');
                body.innerHTML = '';
                fields.forEach((f) => body.appendChild(buildField(f)));
                openModal(`Tambah ${page.title}`);
            }

            async function openEdit(id) {
                const page = pages[state.page];
                const item = await api(`${page.endpoint}/${encodeURIComponent(id)}`);
                const data = item.data || {};
                const fields = await page.form(data, 'edit');
                editing = { mode: 'edit', id, fields };
                const body = document.getElementById('modalBody');
                body.innerHTML = '';
                fields.forEach((f) => body.appendChild(buildField(f)));
                openModal(`Edit ${page.title}`);
            }

            async function doDelete(id) {
                const page = pages[state.page];
                await api(`${page.endpoint}/${encodeURIComponent(id)}`, { method: 'DELETE' });
                toast('Berhasil dihapus.');
                await loadList();
            }

            async function submitModal() {
                const page = pages[state.page];
                const payload = collectFormData(editing.fields);
                if (editing.mode === 'create') {
                    await api(page.endpoint, { method: 'POST', body: payload });
                    toast('Berhasil ditambahkan.');
                } else {
                    await api(`${page.endpoint}/${encodeURIComponent(editing.id)}`, { method: 'PUT', body: payload });
                    toast('Berhasil disimpan.');
                }
                closeModal();
                await loadList();
            }

            function bind() {
                document.getElementById('logoutBtn').addEventListener('click', () => {
                    clearToken();
                    window.location.href = '/login';
                });

                document.getElementById('nav').addEventListener('click', async (e) => {
                    const btn = e.target.closest('button[data-page]');
                    if (!btn) return;
                    state.page = btn.dataset.page;
                    state.q = '';
                    state.current_page = 1;
                    document.getElementById('searchInput').value = '';
                    await loadList();
                });

                document.getElementById('searchInput').addEventListener('keydown', async (e) => {
                    if (e.key !== 'Enter') return;
                    state.q = e.target.value.trim();
                    state.current_page = 1;
                    await loadList();
                });

                document.getElementById('perPageSelect').addEventListener('change', async (e) => {
                    state.per_page = parseInt(e.target.value, 10) || 10;
                    state.current_page = 1;
                    await loadList();
                });

                document.getElementById('refreshBtn').addEventListener('click', async () => {
                    await loadList();
                });

                document.getElementById('createBtn').addEventListener('click', async () => {
                    try {
                        await openCreate();
                    } catch (e) {
                        toast('Gagal membuka form.');
                    }
                });

                document.getElementById('tableBody').addEventListener('click', async (e) => {
                    const btn = e.target.closest('button[data-act]');
                    if (!btn) return;
                    const act = btn.dataset.act;
                    const id = btn.dataset.id;
                    try {
                        if (act === 'edit') await openEdit(id);
                        if (act === 'del') {
                            const ok = confirm('Hapus data ini?');
                            if (ok) await doDelete(id);
                        }
                    } catch (err) {
                        if (err && err.status === 401) {
                            clearToken();
                            window.location.href = '/login';
                            return;
                        }
                        toast('Aksi gagal.');
                    }
                });

                document.getElementById('prevBtn').addEventListener('click', async () => {
                    if (state.current_page <= 1) return;
                    state.current_page -= 1;
                    await loadList();
                });

                document.getElementById('nextBtn').addEventListener('click', async () => {
                    if (state.current_page >= state.last_page) return;
                    state.current_page += 1;
                    await loadList();
                });

                document.getElementById('closeModalBtn').addEventListener('click', closeModal);
                document.getElementById('cancelBtn').addEventListener('click', closeModal);
                document.getElementById('modal').addEventListener('click', (e) => {
                    if (e.target.id === 'modal') closeModal();
                });
                document.getElementById('modalForm').addEventListener('submit', async (e) => {
                    e.preventDefault();
                    try {
                        await submitModal();
                    } catch (err) {
                        if (err && err.status === 401) {
                            clearToken();
                            window.location.href = '/login';
                            return;
                        }
                        toast('Gagal menyimpan. Periksa input.');
                    }
                });
            }

            async function boot() {
                const token = getToken();
                if (!token) {
                    window.location.href = '/login';
                    return;
                }
                try {
                    await loadMe();
                    await loadList();
                } catch (err) {
                    clearToken();
                    window.location.href = '/login';
                }
            }

            bind();
            boot();
        </script>
    </body>
</html>

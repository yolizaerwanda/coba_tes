<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/feather-icons"></script>
    <style>
        body { background:#ede9fe; }

        .menu-btn {
            display:flex; align-items:center; gap:10px;
            width:100%; padding:12px 14px; border-radius:12px;
            background:transparent; color:#6b21a8;
            font-weight:500; transition:0.25s;
        }
        svg { pointer-events:none; }
        .menu-btn span { pointer-events:none; }
        .menu-btn:hover { background:#f3e8ff; transform:translateX(4px); }
        .active-menu {
            background:#9333ea; color:white;
            font-weight:600; box-shadow:0 6px 15px rgba(147,51,234,0.35);
        }

        /* INPUT ERROR */
        .input-error { border-color: #ef4444 !important; }
        .error-msg { color:#ef4444; font-size:0.75rem; margin-top:-4px; margin-bottom:6px; }

        /* SEARCH BAR */
        .search-wrapper {
            position: relative;
            display: inline-flex;
            align-items: center;
        }
        .search-icon {
            position: absolute;
            left: 12px;
            color: #a78bfa;
            pointer-events: none;
        }
        #searchInput {
            padding: 8px 12px 8px 38px;
            border: 1.5px solid #d8b4fe;
            border-radius: 10px;
            font-size: 0.875rem;
            outline: none;
            width: 240px;
            background: white;
            color: #374151;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        #searchInput::placeholder { color: #a78bfa; }
        #searchInput:focus {
            border-color: #9333ea;
            box-shadow: 0 0 0 3px rgba(147,51,234,0.12);
        }
        #clearSearch {
            position: absolute;
            right: 10px;
            background: none;
            border: none;
            cursor: pointer;
            color: #a78bfa;
            font-size: 16px;
            line-height: 1;
            display: none;
            padding: 0;
        }
        #clearSearch:hover { color: #7c3aed; }

        /* TOAST */
        #toastContainer {
            position:fixed; top:20px; right:20px;
            z-index:9999; display:flex; flex-direction:column; gap:10px;
        }
        .toast {
            display:flex; align-items:center; gap:10px;
            padding:12px 18px; border-radius:10px;
            color:white; font-size:0.875rem; font-weight:500;
            box-shadow:0 4px 15px rgba(0,0,0,0.15);
            animation:slideIn 0.3s ease, fadeOut 0.4s ease 2.6s forwards;
            min-width:240px;
        }
        .toast-success { background:#22c55e; }
        .toast-error   { background:#ef4444; }
        @keyframes slideIn {
            from { opacity:0; transform:translateX(60px); }
            to   { opacity:1; transform:translateX(0); }
        }
        @keyframes fadeOut {
            from { opacity:1; transform:translateX(0); }
            to   { opacity:0; transform:translateX(60px); }
        }

        /* DELETE MODAL */
        #deleteModal {
            display:none; position:fixed; inset:0;
            background:rgba(0,0,0,0.45); z-index:1000;
            align-items:center; justify-content:center;
        }
        #deleteModal.show { display:flex; }
        #deleteModal .modal-box {
            background:white; border-radius:20px; padding:2rem;
            width:340px; text-align:center;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
            animation: popIn 0.2s ease;
        }
        @keyframes popIn {
            from { opacity:0; transform:scale(0.92); }
            to   { opacity:1; transform:scale(1); }
        }
        .del-icon-wrap {
            width:60px; height:60px; border-radius:50%;
            background:#fef2f2; display:flex;
            align-items:center; justify-content:center;
            margin:0 auto 1rem;
        }
        .del-title { font-size:18px; font-weight:700; color:#111827; margin:0 0 0.4rem; }
        .del-sub   { font-size:13px; color:#6b7280; margin:0 0 1.5rem; line-height:1.6; }
        .del-actions { display:flex; gap:10px; }
        .btn-cancel {
            flex:1; padding:10px; border-radius:10px;
            border:1.5px solid #e5e7eb; background:#f9fafb;
            font-size:14px; cursor:pointer; font-weight:500;
            color:#374151; transition:0.2s;
        }
        .btn-cancel:hover { background:#f3f4f6; }
        .btn-confirm {
            flex:1; padding:10px; border-radius:10px;
            border:none; background:#ef4444; color:white;
            font-size:14px; font-weight:600; cursor:pointer;
            transition:0.2s;
        }
        .btn-confirm:hover { background:#dc2626; }

        /* Highlight search match */
        mark {
            background: #f3e8ff;
            color: #7c3aed;
            border-radius: 3px;
            padding: 0 2px;
        }
    </style>
</head>
<body class="flex min-h-screen">

<!-- TOAST CONTAINER -->
<div id="toastContainer"></div>

<!-- DELETE MODAL -->
<div id="deleteModal">
    <div class="modal-box">
        <div class="del-icon-wrap">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="3 6 5 6 21 6"></polyline>
                <path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"></path>
                <path d="M10 11v6M14 11v6"></path>
                <path d="M9 6V4h6v2"></path>
            </svg>
        </div>
        <p class="del-title">Hapus data ini?</p>
        <p class="del-sub">Tindakan ini tidak bisa dibatalkan.<br>Data akan dihapus secara permanen.</p>
        <div class="del-actions">
            <button class="btn-cancel" onclick="closeDeleteModal()">Batal</button>
            <button class="btn-confirm" onclick="confirmDelete()">Ya, Hapus</button>
        </div>
    </div>
</div>

<!-- SIDEBAR -->
<div class="w-64 bg-white shadow-xl min-h-screen p-6 flex flex-col sticky top-0 self-start">
    <div class="mb-10">
        <h2 class="text-3xl font-extrabold text-purple-700">Dashboard</h2>
        <p class="text-sm text-gray-400">Management System</p>
    </div>
    <hr class="mb-6">
    <ul class="space-y-3">
        <li>
            <button onclick="showMenu(event,'customer')" class="menu-btn">
                <i data-feather="users"></i><span>Customer</span>
            </button>
        </li>
        <li>
            <button onclick="showMenu(event,'produk')" class="menu-btn">
                <i data-feather="shopping-bag"></i><span>Produk</span>
            </button>
        </li>
        <li>
            <button onclick="showMenu(event,'employee')" class="menu-btn active-menu">
                <i data-feather="user"></i><span>Employee</span>
            </button>
        </li>
    </ul>
</div>

<!-- CONTENT -->
<div class="flex-1 p-10 min-h-screen">

    <!-- BREADCRUMB -->
    <div class="flex items-center gap-2 text-sm text-gray-400 mb-1">
        <span>Dashboard</span>
        <span class="opacity-50">›</span>
        <span id="breadcrumbCurrent" class="text-purple-600 font-medium">Employee</span>
    </div>

    <h2 id="title" class="text-3xl font-bold text-purple-800 mt-1 mb-8">Employee</h2>

    <!-- TOP BAR: Add + Search -->
    <div class="flex items-center justify-between mb-4 gap-3 flex-wrap">
        <button onclick="openModal()"
            class="bg-purple-600 hover:bg-purple-700 text-white px-5 py-2 rounded-lg transition">
            + Add Data
        </button>

        <div class="search-wrapper">
            <span class="search-icon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
            </span>
            <input id="searchInput" type="text" placeholder="Cari nama..." oninput="onSearch(this.value)" />
            <button id="clearSearch" onclick="clearSearch()" title="Hapus pencarian">✕</button>
        </div>
    </div>

    <!-- TABLE -->
    <div class="bg-white shadow-xl rounded-xl p-6">
        <table class="w-full text-left">
            <colgroup>
                <col style="width:5%"><col style="width:25%">
                <col style="width:30%"><col style="width:20%"><col style="width:20%">
            </colgroup>
            <thead><tr class="border-b" id="tableHead"></tr></thead>
            <tbody id="tableData"></tbody>
        </table>
    </div>

    <!-- PAGINATION -->
    <div class="flex items-center justify-between mt-4 text-sm text-gray-500">
        <span id="pageInfo"></span>
        <div class="flex gap-2">
            <button onclick="changePage(-1)" id="btnPrev"
                class="px-3 py-1 rounded-lg border border-purple-300 text-purple-600 hover:bg-purple-50 disabled:opacity-40 disabled:cursor-not-allowed transition">
                ← Prev
            </button>
            <button onclick="changePage(1)" id="btnNext"
                class="px-3 py-1 rounded-lg border border-purple-300 text-purple-600 hover:bg-purple-50 disabled:opacity-40 disabled:cursor-not-allowed transition">
                Next →
            </button>
        </div>
    </div>
</div>

<!-- ADD/EDIT MODAL -->
<div id="modal" class="hidden fixed inset-0 bg-black/40 flex justify-center items-center">
    <div class="bg-white p-6 rounded w-96">
        <h3 id="modalTitle" class="text-xl mb-4">Add Data</h3>
        <input type="hidden" id="editId">

        <input id="nama" placeholder="Nama" class="border w-full mb-1 p-2">
        <p id="errNama" class="error-msg hidden">Nama wajib diisi.</p>

        <div id="fieldAlamat" class="hidden">
            <input id="alamat" placeholder="Alamat" class="border w-full mb-1 p-2">
            <p id="errAlamat" class="error-msg hidden">Alamat wajib diisi.</p>
        </div>
        <div id="fieldNoTelp" class="hidden">
            <input id="no_telp" placeholder="No Telp" type="text" class="border w-full mb-1 p-2">
            <p id="errNoTelp" class="error-msg hidden">No Telp wajib diisi.</p>
        </div>
        <div id="fieldHarga" class="hidden">
            <input id="harga" placeholder="Harga" type="number" class="border w-full mb-1 p-2">
            <p id="errHarga" class="error-msg hidden">Harga wajib diisi.</p>
        </div>
        <div id="fieldDivisi" class="hidden">
            <select id="divisi" class="border w-full mb-1 p-2">
                <option value="" disabled selected>-- Pilih Divisi --</option>
                <option>KASIR</option><option>KOKI</option><option>WAITER</option>
            </select>
            <p id="errDivisi" class="error-msg hidden">Divisi wajib dipilih.</p>
        </div>
        <div id="fieldTypeCustomer" class="hidden">
            <select id="typeCustomer" class="border w-full mb-4 p-2">
                <option>REGULAR</option><option>VIP</option>
            </select>
        </div>
        <div id="fieldTypeProduk" class="hidden">
            <select id="typeProduk" class="border w-full mb-4 p-2">
                <option>MAKANAN</option><option>MINUMAN</option>
            </select>
        </div>

        <div class="mt-4">
            <button onclick="saveData()" class="bg-purple-500 text-white px-4 py-2 rounded">Save</button>
            <button onclick="closeModal()" class="ml-2 bg-gray-300 px-4 py-2 rounded">Cancel</button>
        </div>
    </div>
</div>

<script>
const menuConfig = {
    customer: { api: '/api/customers' },
    produk:   { api: '/api/products' },
    employee: { api: '/api/employees' }
};
const tableHeaders = {
    customer: ['No','Nama','No Telp','Type','Aksi'],
    produk:   ['No','Nama','Harga','Type','Aksi'],
    employee: ['No','Nama','Alamat','Divisi','Aksi']
};

let currentMenu = "employee";
let currentPage = 1;
const perPage = 10;
let allData = [];
let filteredData = [];
let searchQuery = '';
let pendingDeleteId = null;

// ─── TOAST ───────────────────────────────────────────────
function showToast(message, type = 'success') {
    const container = document.getElementById('toastContainer');
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.innerHTML = `<span>${type === 'success' ? '✓' : '✕'}</span><span>${message}</span>`;
    container.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
}

// ─── VALIDATION ──────────────────────────────────────────
function clearErrors() {
    ['nama','alamat','no_telp','harga','divisi'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.classList.remove('input-error');
    });
    ['errNama','errAlamat','errNoTelp','errHarga','errDivisi'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.classList.add('hidden');
    });
}
function showError(inputId, errId) {
    const input = document.getElementById(inputId);
    const err   = document.getElementById(errId);
    if (input) input.classList.add('input-error');
    if (err)   err.classList.remove('hidden');
}
function validateForm() {
    clearErrors();
    let valid = true;
    if (!document.getElementById('nama').value.trim()) { showError('nama','errNama'); valid = false; }
    if (currentMenu === 'employee') {
        if (!document.getElementById('alamat').value.trim()) { showError('alamat','errAlamat'); valid = false; }
        if (!document.getElementById('divisi').value) { showError('divisi','errDivisi'); valid = false; }
    } else if (currentMenu === 'customer') {
        if (!document.getElementById('no_telp').value.trim()) { showError('no_telp','errNoTelp'); valid = false; }
    } else if (currentMenu === 'produk') {
        const h = document.getElementById('harga').value.trim();
        if (!h || Number(h) <= 0) { showError('harga','errHarga'); valid = false; }
    }
    return valid;
}

// ─── SEARCH ──────────────────────────────────────────────
function onSearch(value) {
    searchQuery = value.trim().toLowerCase();
    document.getElementById('clearSearch').style.display = searchQuery ? 'block' : 'none';
    applyFilter();
}
function clearSearch() {
    document.getElementById('searchInput').value = '';
    searchQuery = '';
    document.getElementById('clearSearch').style.display = 'none';
    applyFilter();
}
function applyFilter() {
    if (!searchQuery) {
        filteredData = [...allData];
    } else {
        filteredData = allData.filter(e =>
            e.nama && e.nama.toLowerCase().includes(searchQuery)
        );
    }
    currentPage = 1;
    renderTable();
}
function highlight(text) {
    if (!searchQuery || !text) return text ?? '-';
    const regex = new RegExp(`(${searchQuery.replace(/[.*+?^${}()|[\]\\]/g,'\\$&')})`, 'gi');
    return String(text).replace(regex, '<mark>$1</mark>');
}

// ─── MENU ────────────────────────────────────────────────
function showMenu(event, menu) {
    currentMenu = menu;
    clearSearch();
    document.getElementById('searchInput').value = '';

    const label = menu.charAt(0).toUpperCase() + menu.slice(1);
    document.getElementById("title").innerText = label;
    document.getElementById("breadcrumbCurrent").innerText = label;
    document.querySelectorAll(".menu-btn").forEach(btn => btn.classList.remove("active-menu"));
    event.currentTarget.classList.add("active-menu");
    loadData();
}
function renderHead() {
    document.getElementById("tableHead").innerHTML =
        tableHeaders[currentMenu].map(h => `<th class="pb-3">${h}</th>`).join('');
}

// ─── MODAL (add/edit) ─────────────────────────────────────
function openModal() {
    clearErrors();
    if (!document.getElementById("editId").value) {
        ['nama','alamat','no_telp','harga'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.value = '';
        });
        document.getElementById("divisi").value = '';
        document.getElementById("modalTitle").innerText = "Add Data";
    }
    ['fieldAlamat','fieldNoTelp','fieldHarga','fieldDivisi','fieldTypeCustomer','fieldTypeProduk']
        .forEach(id => document.getElementById(id).classList.add("hidden"));
    if (currentMenu === 'employee') {
        document.getElementById("fieldAlamat").classList.remove("hidden");
        document.getElementById("fieldDivisi").classList.remove("hidden");
    } else if (currentMenu === 'customer') {
        document.getElementById("fieldNoTelp").classList.remove("hidden");
        document.getElementById("fieldTypeCustomer").classList.remove("hidden");
    } else if (currentMenu === 'produk') {
        document.getElementById("fieldHarga").classList.remove("hidden");
        document.getElementById("fieldTypeProduk").classList.remove("hidden");
    }
    document.getElementById('modal').classList.remove("hidden");
}
function closeModal() {
    document.getElementById("editId").value = '';
    clearErrors();
    document.getElementById('modal').classList.add("hidden");
}
function editData(id) {
    const e = allData.find(x => x.id === id);
    if (!e) return;
    document.getElementById("editId").value = e.id;
    document.getElementById("nama").value = e.nama;
    if (currentMenu === 'employee') {
        document.getElementById("alamat").value = e.alamat;
        document.getElementById("divisi").value = e.divisi;
    } else if (currentMenu === 'customer') {
        document.getElementById("no_telp").value = e.no_telp;
        document.getElementById("typeCustomer").value = e.type;
    } else if (currentMenu === 'produk') {
        document.getElementById("harga").value = e.harga;
        document.getElementById("typeProduk").value = e.type;
    }
    document.getElementById("modalTitle").innerText = "Edit Data";
    openModal();
}

// ─── DELETE (custom modal) ────────────────────────────────
function deleteData(id) {
    pendingDeleteId = id;
    document.getElementById('deleteModal').classList.add('show');
}
function closeDeleteModal() {
    pendingDeleteId = null;
    document.getElementById('deleteModal').classList.remove('show');
}
async function confirmDelete() {
    if (!pendingDeleteId) return;
    closeDeleteModal();
    try {
        await fetch(`${menuConfig[currentMenu].api}/${pendingDeleteId}`, { method: 'DELETE' });
        const label = currentMenu.charAt(0).toUpperCase() + currentMenu.slice(1);
        showToast(`Data ${label} berhasil dihapus.`);
        loadData();
    } catch (err) {
        showToast('Gagal menghapus data. Coba lagi.', 'error');
    }
}

// ─── DATA ────────────────────────────────────────────────
async function loadData() {
    if (currentMenu !== 'employee') {
        allData = [];
        filteredData = [];
        currentPage = 1;
        renderTable();
        return;
    }
    const res = await fetch(menuConfig[currentMenu].api);
    allData = await res.json();
    applyFilter();
}
function renderTable() {
    renderHead();
    const total = filteredData.length;
    const totalPages = Math.ceil(total / perPage) || 1;
    const start = (currentPage - 1) * perPage;
    const end = start + perPage;
    const pageData = filteredData.slice(start, end);

    const isSearching = !!searchQuery;

    if (total === 0) {
        document.getElementById('tableData').innerHTML = `
        <tr><td colspan="5" class="text-center text-gray-400 py-6">
            ${isSearching
                ? `Tidak ada hasil untuk "<strong>${searchQuery}</strong>"`
                : 'Tidak ada data'}
        </td></tr>`;
        document.getElementById("pageInfo").innerText = '';
        document.getElementById("btnPrev").disabled = true;
        document.getElementById("btnNext").disabled = true;
        return;
    }

    let rows = "";
    pageData.forEach((e, index) => {
        const no = start + index + 1;
        let col3, col4;
        if (currentMenu === 'customer') { col3 = e.no_telp; col4 = e.type; }
        else if (currentMenu === 'produk') { col3 = e.harga; col4 = e.type; }
        else { col3 = e.alamat; col4 = e.divisi; }

        rows += `
        <tr class="border-b">
            <td class="py-2">${no}</td>
            <td class="py-2">${highlight(e.nama)}</td>
            <td class="py-2">${col3 ?? '-'}</td>
            <td class="py-2">${col4 ?? '-'}</td>
            <td class="py-2">
                <button onclick="editData(${e.id})"
                    class="bg-blue-400 text-white px-2 py-1 rounded mr-1">Edit</button>
                <button onclick="deleteData(${e.id})"
                    class="bg-red-400 text-white px-2 py-1 rounded">Delete</button>
            </td>
        </tr>`;
    });
    document.getElementById('tableData').innerHTML = rows;

    const label = isSearching
        ? ` (hasil pencarian "<strong>${searchQuery}</strong>")`
        : '';
    document.getElementById("pageInfo").innerHTML =
        `Menampilkan ${start + 1}–${Math.min(end, total)} dari ${total} data${label}`;
    document.getElementById("btnPrev").disabled = currentPage === 1;
    document.getElementById("btnNext").disabled = currentPage === totalPages;
}
function changePage(arah) {
    const totalPages = Math.ceil(filteredData.length / perPage) || 1;
    currentPage = Math.min(Math.max(1, currentPage + arah), totalPages);
    renderTable();
}

// ─── SAVE ─────────────────────────────────────────────────
async function saveData() {
    if (!validateForm()) return;
    const id     = document.getElementById("editId").value;
    const api    = menuConfig[currentMenu].api;
    const isEdit = !!id;
    let body = { nama: document.getElementById("nama").value.trim() };
    if (currentMenu === 'employee') {
        body.alamat = document.getElementById("alamat").value.trim();
        body.divisi = document.getElementById("divisi").value;
    } else if (currentMenu === 'customer') {
        body.no_telp = document.getElementById("no_telp").value.trim();
        body.type    = document.getElementById("typeCustomer").value;
    } else if (currentMenu === 'produk') {
        body.harga = document.getElementById("harga").value;
        body.type  = document.getElementById("typeProduk").value;
    }
    try {
        await fetch(isEdit ? `${api}/${id}` : api, {
            method: isEdit ? 'PUT' : 'POST',
            headers: { 'Content-Type':'application/json', 'Accept':'application/json' },
            body: JSON.stringify(body)
        });
        const label = currentMenu.charAt(0).toUpperCase() + currentMenu.slice(1);
        showToast(isEdit
            ? `Data ${label} berhasil diperbarui.`
            : `Data ${label} berhasil ditambahkan.`);
        closeModal();
        loadData();
    } catch (err) {
        showToast('Terjadi kesalahan. Coba lagi.', 'error');
    }
}

loadData();
feather.replace();
</script>
</body>
</html>
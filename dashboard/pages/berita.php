<?php
include_once __DIR__ . "/../koneksi.php";

// Hapus berita
if ($_SESSION['level'] == 'admin' && isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];

    $row = $koneksi->query("SELECT image FROM artikel WHERE id=$id")->fetch_assoc();
    if ($row && !empty($row['image'])) {
        $file = __DIR__ . "/../upload/" . $row['image'];
        if (file_exists($file))
            unlink($file);
    }

    $koneksi->query("DELETE FROM artikel WHERE id=$id");
    echo '<script>window.location.href="?page=berita&msg=hapus";</script>';
    exit;
}

$filter_kategori = $_GET['kategori'] ?? '';
$where = $filter_kategori ? "WHERE kategori = '" . $koneksi->real_escape_string($filter_kategori) . "'" : "";
$result = $koneksi->query("SELECT * FROM artikel $where ORDER BY id DESC");

$kategori_list = ['Tradisi', 'Tokoh', 'Properti', 'Festival', 'Kesenian'];

// Fetch all rows into a PHP array so we can pass to JS
$all_rows = [];
while ($row = $result->fetch_assoc()) {
    $all_rows[] = $row;
}
?>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<style>
    .content-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        border: 1px solid #f0f0f0;
        margin-left: 26px;
    }

    .card-header-custom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 16px;
        border-bottom: 1px solid #f3f3f3;
    }

    .card-header-right {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* Search */
    .search-wrap input {
        border: 1.5px solid #e2d8d4;
        border-radius: 20px;
        padding: 7px 12px;
        font-size: 13px;
        color: #2D1E17;
        outline: none;
        width: 200px;
        transition: border-color 0.2s;
    }

    .search-wrap input:focus {
        border-color: #7A6258;
        box-shadow: 0 0 0 3px rgba(45, 30, 23, 0.08);
    }

    /* Filter dropdown */
    .filter-kategori-select {
        appearance: none;
        -webkit-appearance: none;
        background-color: #fff;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24'%3E%3Cpath fill='%232D1E17' d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 8px center;
        border: 1.5px solid #e2d8d4;
        border-radius: 20px;
        padding: 7px 28px 7px 12px;
        font-size: 13px;
        color: #2D1E17;
        cursor: pointer;
        outline: none;
        transition: border-color 0.2s;
    }

    .filter-kategori-select:focus {
        border-color: #7A6258;
        box-shadow: 0 0 0 3px rgba(45, 30, 23, 0.08);
    }

    /* Tabel */
    .custom-table {
        width: 100%;
        border-collapse: collapse;
        table-layout: auto;
    }

    .custom-table td {
        padding: 13px 14px;
        border-bottom: 1px solid #f0f0f0;
        vertical-align: middle;
        font-size: 13.5px;
        color: #374151;
    }

    .custom-table tr:hover td {
        background: #f9f9f9;
    }

    /* ===== SORT BUTTON ===== */
    .custom-table thead th {
        padding: 0 !important;
        background: #f8f9fa;
        border-bottom: 2px solid #e5e5e5;
    }

    .th-inner {
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 11px 14px;
    }

    .th-label {
        font-weight: 600;
        color: #4b5563;
        font-size: 12.5px;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        white-space: nowrap;
    }

    .sort-btn {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 8px;
        border-radius: 20px;
        border: 1.5px solid #ddd;
        background: #fff;
        font-size: 11px;
        font-weight: 600;
        color: #7A6258;
        cursor: pointer;
        transition: all 0.15s;
        white-space: nowrap;
        line-height: 1.4;
        user-select: none;
        flex-shrink: 0;
    }

    .sort-btn:hover {
        border-color: #7A6258;
        background: #fdf6f4;
        color: #2D1E17;
    }

    .sort-btn.active-asc {
        background: #2D1E17;
        border-color: #2D1E17;
        color: #fff;
    }

    .sort-btn.active-desc {
        background: #7A6258;
        border-color: #7A6258;
        color: #fff;
    }

    /* Gambar */
    .img-thumbnail-tbl {
        width: 56px;
        height: 42px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid #ddd;
    }

    /* Action buttons */
    .btn-aksi {
        padding: 6px 13px;
        font-size: 12.5px;
        font-weight: 600;
        border-radius: 7px;
        text-decoration: none;
        display: inline-block;
        border: none;
        cursor: pointer;
        line-height: 1.4;
        white-space: nowrap;
    }

    .btn-detail {
        background: #0066cc;
        border-radius: 20px;
        color: white;
    }

    .btn-detail:hover {
        background: #0066cc;
        border-radius: 20px;
        color: white;
    }

    .btn-edit {
        background: #5a6c4f;
        border-radius: 20px;
        color: white;
    }

    .btn-edit:hover {
        background: #5a6c4f;
        border-radius: 20px;
        color: white;
    }

    .btn-hapus {
        background: #a83232;
        border-radius: 20px;
        color: white;
    }

    .btn-hapus:hover {
        background: #a83232;
        border-radius: 20px;
        color: white;
    }

    /* Tombol tambah */
    .btn-tambah {
        background: #523F31;
        color: white;
        padding: 7px 16px;
        border-radius: 20px;
        text-decoration: none;
        font-weight: 600;
        font-size: 13.5px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background 0.2s;
        white-space: nowrap;
    }

    .btn-tambah:hover {
        background: #796254;
        color: white;
    }

    /* Badge kategori */
    .badge-kategori {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
    }

    .badge-tradisi {
        background: #dbeafe;
        color: #21A2D1;
    }

    .badge-tokoh {
        background: #dbeafe;
        color: #358839;
    }

    .badge-properti {
        background: #dbeafe;
        color: #21A2D1;
    }

    .badge-festival {
        background: #dbeafe;
        color: #FA955A;
    }

    .badge-kesenian {
        background: #dbeafe;
        color: #21A2D1;
    }

    .badge-default {
        background: #dbeafe;
        color: #6b7280;
    }

    /* ===== CUSTOM PAGINATION ===== */
    .dt-bottom-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 14px;
    }

    .dt-info {
        font-size: 12.5px;
        color: #9ca3af;
    }

    .dt-pagination {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .dt-pagination .pag-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 34px;
        padding: 0 14px;
        border-radius: 20px;
        border: 1.5px solid #e2d8d4;
        background: #fff;
        color: #2D1E17;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s;
        user-select: none;
    }

    .dt-pagination .pag-btn:hover:not(:disabled) {
        background: #f5ede8;
        border-color: #c4a99e;
    }

    .dt-pagination .pag-btn:disabled {
        color: #d1d5db;
        border-color: transparent;
        background: transparent;
        cursor: default;
    }

    .dt-pagination .pag-counter {
        font-size: 13px;
        color: #6b7280;
        font-weight: 500;
        min-width: 80px;
        text-align: center;
    }

    /* Empty state */
    .empty-row td {
        text-align: center;
        padding: 40px 14px;
        color: #aaa;
        font-size: 13.5px;
    }
</style>

<div class="content-card">

    <div class="card-header-custom">
        <h2 style="margin:0; font-weight:700; font-size:20px; color:#483834;">Daftar Artikel</h2>
        <div class="card-header-right">

            <!-- Filter Kategori -->
            <select class="filter-kategori-select" onchange="window.location.href='?page=berita&kategori='+this.value">
                <option value="">Semua</option>
                <?php foreach ($kategori_list as $kat): ?>
                    <option value="<?= $kat ?>" <?= $filter_kategori === $kat ? 'selected' : '' ?>>
                        <?= $kat ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <!-- Search -->
            <div class="search-wrap">
                <input type="text" id="customSearch" placeholder="Cari berita...">
            </div>

            <?php if ($_SESSION['level'] == 'admin'): ?>
                <a href="?page=form_tambah_berita" class="btn-tambah">+ Tambah Artikel</a>
            <?php endif; ?>
        </div>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div style="padding:12px 16px; background:#d4edda; color:#155724; border-radius:10px; margin-bottom:16px;">
            <?= $_GET['msg'] == 'tambah' ? 'Berita berhasil ditambahkan!' :
                ($_GET['msg'] == 'edit' ? 'Berita berhasil diperbarui!' : 'Berita berhasil dihapus!') ?>
        </div>
    <?php endif; ?>

    <table id="beritaTable" class="custom-table" style="width:100%">
        <thead>
            <tr>
                <th style="width:50px">
                    <div class="th-inner"><span class="th-label">No</span></div>
                </th>
                <th style="width:80px">
                    <div class="th-inner"><span class="th-label">Gambar</span></div>
                </th>
                <th style="min-width:150px">
                    <div class="th-inner">
                        <span class="th-label">Judul</span>
                        <button class="sort-btn" data-col="2">↕ Sort</button>
                    </div>
                </th>
                <th style="width:120px">
                    <div class="th-inner">
                        <span class="th-label">Kategori</span>
                        <button class="sort-btn" data-col="3">↕ Sort</button>
                    </div>
                </th>
                <th style="width:150px">
                    <div class="th-inner">
                        <span class="th-label">Author</span>
                        <button class="sort-btn" data-col="4">↕ Sort</button>
                    </div>
                </th>
                <th style="width:160px">
                    <div class="th-inner">
                        <span class="th-label">Tanggal</span>
                        <button class="sort-btn" data-col="5">↕ Sort</button>
                    </div>
                </th>
                <th style="width:200px; text-align:center;">
                    <div class="th-inner" style="justify-content:center;">
                        <span class="th-label">Aksi</span>
                    </div>
                </th>
            </tr>
        </thead>
        <tbody id="tableBody">
            <!-- Rows rendered by JS -->
        </tbody>
    </table>

    <div class="dt-bottom-row">
        <div class="dt-info" id="dtInfo"></div>
        <div class="dt-pagination">
            <button class="pag-btn" id="btnPrev" onclick="changePage(-1)">← Sebelumnya</button>
            <span class="pag-counter" id="pagCounter"></span>
            <button class="pag-btn" id="btnNext" onclick="changePage(1)">Berikutnya →</button>
        </div>
    </div>

</div>

<script>

    const rawData = <?= json_encode(array_values($all_rows)) ?>;
    const max_show = 10;   
    let currentOffset = 0;   
    let filteredData = [...rawData];
    let sortState = {}; 

    const badgeMap = {
        tradisi: 'badge-tradisi',
        tokoh: 'badge-tokoh',
        properti: 'badge-properti',
        festival: 'badge-festival',
        kesenian: 'badge-kesenian',
    };

    function getBadgeClass(kategori) {
        return badgeMap[(kategori || '').toLowerCase()] || 'badge-default';
    }

    function escHtml(str) {
        const d = document.createElement('div');
        d.textContent = str || '';
        return d.innerHTML;
    }

    function formatDate(dateStr) {
        if (!dateStr) return '-';
        return dateStr.substring(0, 10); // YYYY-MM-DD
    }

    function renderTable() {
        const tbody = document.getElementById('tableBody');
        const total = filteredData.length;

        // Clamp offset
        if (currentOffset >= total && total > 0) {
            currentOffset = Math.max(0, total - max_show);
        }

        // Slice the visible window
        const slice = filteredData.slice(currentOffset, currentOffset + max_show);
        const start = total === 0 ? 0 : currentOffset + 1;
        const end = Math.min(currentOffset + max_show, total);

        // Build rows
        let html = '';
        if (slice.length === 0) {
            html = `<tr class="empty-row"><td colspan="7">Tidak ada data yang cocok.</td></tr>`;
        } else {
            slice.forEach((row, i) => {
                const no = currentOffset + i + 1;
                const imgSrc = row.image
                    ? `<img src="upload/${escHtml(row.image)}" class="img-thumbnail-tbl" alt="gambar">`
                    : `<div style="width:56px;height:42px;background:#e5e9f0;border-radius:6px;display:flex;align-items:center;justify-content:center;font-size:11px;color:#aaa;">-</div>`;
                const badge = getBadgeClass(row.kategori);
                const isAdmin = <?= json_encode($_SESSION['level'] === 'admin') ?>;

                const editHapus = isAdmin
                    ? `<a href="?page=form_edit_berita&id=${row.id}" class="btn-aksi btn-edit">Edit</a>
                   <a href="?page=berita&hapus=${row.id}" class="btn-aksi btn-hapus"
                      onclick="return confirm('Yakin hapus berita ini?')">Hapus</a>`
                    : '';

                html += `
            <tr>
                <td>${no}</td>
                <td>${imgSrc}</td>
                <td>${escHtml(row.title)}</td>
                <td><span class="badge-kategori ${badge}">${escHtml(row.kategori || '-')}</span></td>
                <td>${escHtml(row.author)}</td>
                <td>${formatDate(row.date)}</td>
                <td style="text-align:center;">
                    <div style="display:flex;gap:5px;align-items:center;justify-content:center;">
                        <a href="?page=detail_berita&id=${row.id}" class="btn-aksi btn-detail">Detail</a>
                        ${editHapus}
                    </div>
                </td>
            </tr>`;
            });
        }

        tbody.innerHTML = html;

        // Update info
        document.getElementById('dtInfo').textContent =
            total === 0
                ? 'Tidak ada data'
                : `Menampilkan ${start}–${end} dari ${total} data`;

        // Update pagination buttons
        const totalPages = Math.ceil(total / max_show);
        const currentPage = Math.floor(currentOffset / max_show) + 1;

        document.getElementById('pagCounter').textContent =
            total === 0 ? '' : `Halaman ${currentPage} / ${totalPages}`;

        document.getElementById('btnPrev').disabled = (currentOffset <= 0);
        document.getElementById('btnNext').disabled = (currentOffset + max_show >= total);
    }

    // ─── CHANGE PAGE (Next / Prev) ────────────────────────────────────────────────
    function changePage(direction) {
        // direction: +1 = next, -1 = prev
        const newOffset = currentOffset + (direction * max_show);
        const total = filteredData.length;

        if (newOffset < 0) {
            currentOffset = 0;
        } else if (newOffset >= total) {
            // already at last page — do nothing
            return;
        } else {
            currentOffset = newOffset;
        }

        renderTable();
    }

    // ─── SEARCH ──────────────────────────────────────────────────────────────────
    document.getElementById('customSearch').addEventListener('keyup', function () {
        const query = this.value.toLowerCase().trim();

        filteredData = rawData.filter(row =>
            (row.title || '').toLowerCase().includes(query) ||
            (row.kategori || '').toLowerCase().includes(query) ||
            (row.author || '').toLowerCase().includes(query)
        );

        // Re-apply current sort after search
        applySortToFiltered();

        currentOffset = 0;
        renderTable();
    });

    // ─── SORT ─────────────────────────────────────────────────────────────────────
    // Map column index → data key
    const colKeyMap = {
        2: 'title',
        3: 'kategori',
        4: 'author',
        5: 'date',
    };

    function applySortToFiltered() {
        // Find which column is currently sorted
        const activeCol = Object.keys(sortState).find(k => sortState[k]);
        if (!activeCol) return;

        const key = colKeyMap[activeCol];
        const dir = sortState[activeCol];
        if (!key) return;

        filteredData.sort((a, b) => {
            const va = (a[key] || '').toLowerCase();
            const vb = (b[key] || '').toLowerCase();
            if (va < vb) return dir === 'asc' ? -1 : 1;
            if (va > vb) return dir === 'asc' ? 1 : -1;
            return 0;
        });
    }

    $(document).on('click', '.sort-btn', function () {
        const col = parseInt($(this).data('col'));
        const current = sortState[col] || null;
        let next;

        if (col === 5) {
            // Date: default desc (newest first)
            next = (current === null || current === 'asc') ? 'desc' : 'asc';
        } else {
            next = (current === null || current === 'desc') ? 'asc' : 'desc';
        }

        // Reset all sort buttons & state
        $('.sort-btn').removeClass('active-asc active-desc').text('↕ Sort');
        sortState = {};

        sortState[col] = next;

        if (next === 'asc') {
            const label = (col === 5) ? '↑ Lama' : '↑ A–Z';
            $(this).addClass('active-asc').text(label);
        } else {
            const label = (col === 5) ? '↓ Terbaru' : '↓ Z–A';
            $(this).addClass('active-desc').text(label);
        }

        applySortToFiltered();
        currentOffset = 0;
        renderTable();
    });

    // ─── INIT ─────────────────────────────────────────────────────────────────────
    renderTable();
</script>
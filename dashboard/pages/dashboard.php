<?php
include_once __DIR__ . "/../koneksi.php";

$isAdmin = ($_SESSION['level'] == 'admin');

$total_berita = $koneksi->query("SELECT COUNT(*) AS total FROM artikel")->fetch_assoc()['total'];
$total_user = $koneksi->query("SELECT COUNT(*) AS total FROM tb_user2")->fetch_assoc()['total'];
$total_admin = $koneksi->query("SELECT COUNT(*) AS total FROM tb_user2 WHERE level='admin'")->fetch_assoc()['total'];
$total_laporan = $koneksi->query("SELECT COUNT(*) AS total FROM tb_laporan")->fetch_assoc()['total'];

$berita_terbaru = $koneksi->query("SELECT * FROM artikel ORDER BY id DESC");

$username = $_SESSION['username'];

if (isset($_POST['tambah_todo']) && !empty(trim($_POST['todo_text']))) {
    $text = trim($_POST['todo_text']);
    $stmt = $koneksi->prepare("INSERT INTO tb_todo (username, task, done) VALUES (?, ?, 0)");
    $stmt->bind_param("ss", $username, $text);
    $stmt->execute();
    echo '<script>window.location.href="?page=dashboard";</script>';
    exit;
}

if (isset($_GET['todo_toggle'])) {
    $tid = (int) $_GET['todo_toggle'];
    $koneksi->query("UPDATE tb_todo SET done = NOT done WHERE id = $tid AND username = '$username'");
    echo '<script>window.location.href="?page=dashboard";</script>';
    exit;
}

if (isset($_GET['todo_hapus'])) {
    $tid = (int) $_GET['todo_hapus'];
    $koneksi->query("DELETE FROM tb_todo WHERE id = $tid AND username = '$username'");
    echo '<script>window.location.href="?page=dashboard";</script>';
    exit;
}

$todos = $koneksi->query("SELECT * FROM tb_todo WHERE username = '$username' ORDER BY done ASC, id DESC");
?>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.dataTables.min.css">

<style>
    .dashboard-header {
        margin-bottom: 32px;
    }

    .dashboard-header h2 {
        font-size: 24px;
        font-weight: 800;
        color: #483834;
        margin: 0;
    }

    .dashboard-header p {
        font-size: 14.5px;
        color: #6b7280;
        margin-top: 6px;
    }

    .dashboard-content {
        padding-left: 25px;
        padding-right: 20px;
    }

    .stat-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 24px;
        max-width: 820px;
    }

    .stat-card {
        background: #ffffff;
        border-radius: 14px;
        padding: 20px 18px;
        border: 1px solid #e8d9c7;
        display: flex;
        align-items: center;
        gap: 16px;
        transition: all 0.2s;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
    }

    .stat-card.dark {
        background: #2D1E17 !important;
        border: none;
    }

    .stat-icon {
        width: 52px;
        height: 52px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .stat-number {
        font-size: 28px;
        font-weight: 700;
        color: #2D1E17;
        line-height: 1;
    }

    .stat-card.dark .stat-number {
        color: #f5ede4;
    }

    .stat-label {
        font-size: 13px;
        color: #8a6f5c;
        margin-top: 4px;
    }

    .stat-card.dark .stat-label {
        color: #c8b39a;
    }

    .main-content {
        display: grid;
        grid-template-columns: 2fr 0.95fr;
        gap: 24px;
    }

    .content-card,
    .todo-card {
        background: white;
        border-radius: 20px;
        padding: 22px;
        border: 1px solid #f0f0f0;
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

    .card-header-right .dt-search-wrap {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        color: #6b7280;
    }

    .card-header-right .dt-search-wrap input {
        border: 1.5px solid #e2d8d4;
        border-radius: 20px;
        padding: 7px 12px;
        font-size: 13px;
        color: #2D1E17;
        outline: none;
        width: 180px;
        transition: border-color 0.2s;
    }

    .card-header-right .dt-search-wrap input:focus {
        border-color: #7A6258;
        box-shadow: 0 0 0 3px rgba(45, 30, 23, 0.08);
    }

    /* Tabel */
    .custom-table {
        width: 100%;
        border-collapse: collapse;
    }

    .custom-table td {
        padding: 13px 14px;
        border-bottom: 1px solid #f0f0f0;
        vertical-align: middle;
        font-size: 13.5px;
        color: #374151;
    }

    .custom-table tr:hover td {
        background: #fafafa;
    }

    /* ===== SORT BUTTON (sama persis kayak berita.php) ===== */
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
        border-color: #2D1E17;
        background: #fdf6f4;
        color: #2D1E17;
    }

    .sort-btn.active-asc {
        background: #2D1E17;
        border-color: #2D1E17;
        color: #fff;
    }

    .sort-btn.active-desc {
        background: #2D1E17;
        border-color: #2D1E17;
        color: #fff;
    }

    /* Sembunyikan default DataTables sort icons */
    table.dataTable thead th::before,
    table.dataTable thead th::after {
        display: none !important;
    }

    table.dataTable thead th {
        cursor: default !important;
    }

    .btn-custom {
        padding: 8px 18px;
        font-size: 13.5px;
        border-radius: 20px;
        text-decoration: none;
        font-weight: 600;
        display: inline-block;
    }

    .btn-custom-primary {
        background: #2D1E17;
        color: white;
    }

    .btn-custom-primary:hover {
        background: #483834;
        color: white;
    }

    .btn-detail-dash {
        padding: 6px 14px;
        font-size: 12.5px;
        border-radius: 20px;
        text-decoration: none;
        font-weight: 600;
        background: #8B5A2B;
        color: white;
        display: inline-block;
    }

    .btn-detail-dash:hover {
        background: #8B5A2B;
        color: white;
    }

    /* DataTables overrides */
    .dataTables_wrapper {
        font-family: inherit;
        font-size: 13.5px;
        color: #374151;
    }

    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter {
        display: none !important;
    }

    .dataTables_wrapper .dataTables_info {
        font-size: 12.5px;
        color: #9ca3af;
        float: none !important;
        padding: 0 !important;
    }

    .dt-bottom-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 12px;
    }

    .dataTables_wrapper .dataTables_paginate {
        float: none !important;
        padding: 0 !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        min-width: 34px;
        height: 34px;
        padding: 0 10px !important;
        margin: 0 2px !important;
        border-radius: 8px !important;
        border: 1.5px solid transparent !important;
        background: transparent !important;
        background-image: none !important;
        color: #6b7280 !important;
        font-size: 13px !important;
        font-weight: 500;
        cursor: pointer;
        box-shadow: none !important;
        line-height: 1;
        text-decoration: none;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.previous,
    .dataTables_wrapper .dataTables_paginate .paginate_button.next {
        border-color: #e2d8d4 !important;
        color: #2D1E17 !important;
        padding: 0 14px !important;
        background: #fff !important;
        background-image: none !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.previous:hover,
    .dataTables_wrapper .dataTables_paginate .paginate_button.next:hover {
        background: #f5ede8 !important;
        background-image: none !important;
        border-color: #c4a99e !important;
        color: #2D1E17 !important;
        box-shadow: none !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button:not(.current):not(.disabled):not(.previous):not(.next):hover {
        background: #f5ede8 !important;
        background-image: none !important;
        border-color: #e2d8d4 !important;
        color: #2D1E17 !important;
        box-shadow: none !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.current,
    .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
        background: #2D1E17 !important;
        background-image: none !important;
        border-color: #2D1E17 !important;
        color: #fff !important;
        box-shadow: none !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.disabled,
    .dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover {
        background: transparent !important;
        background-image: none !important;
        border-color: transparent !important;
        color: #d1d5db !important;
        cursor: default;
        box-shadow: none !important;
    }

    #artikelTable.dataTable {
        border-collapse: collapse !important;
        margin-top: 0 !important;
    }

    #artikelTable.dataTable.no-footer {
        border-bottom: none !important;
    }

    /* TODO */
    .todo-card {
        height: 100%;
    }

    .todo-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
    }

    .todo-title {
        font-size: 15.5px;
        font-weight: 800;
        color: #483834;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .todo-add-btn {
        width: 34px;
        height: 34px;
        background: #2D1E17;
        border: none;
        border-radius: 10px;
        color: white;
        font-size: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background 0.15s;
    }

    .todo-add-btn:hover {
        background: #483834;
    }

    .todo-input-wrap {
        display: none;
        margin-bottom: 12px;
        gap: 8px;
    }

    .todo-input-wrap.show {
        display: flex;
    }

    .todo-input-wrap input[type="text"] {
        flex: 1;
        border: 1.5px solid #e2d8d4;
        border-radius: 8px;
        padding: 7px 12px;
        font-size: 13px;
        color: #2D1E17;
        outline: none;
        transition: border-color 0.2s;
    }

    .todo-input-wrap input[type="text"]:focus {
        border-color: #7A6258;
        box-shadow: 0 0 0 3px rgba(45, 30, 23, 0.08);
    }

    .todo-input-wrap button[type="submit"] {
        padding: 7px 14px;
        background: #2D1E17;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.15s;
    }

    .todo-input-wrap button[type="submit"]:hover {
        background: #483834;
    }

    .todo-list {
        max-height: 420px;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .todo-item {
        display: flex;
        align-items: center;
        gap: 12px;
        background: white;
        border: 1px solid #ede9e3;
        border-radius: 12px;
        padding: 10px 14px;
        transition: background 0.15s;
    }

    .todo-item:hover {
        background: #f8f6f2;
    }

    .todo-check {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        border: 2px solid #ccc;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ccc;
        cursor: pointer;
        text-decoration: none;
        flex-shrink: 0;
        transition: all 0.15s;
    }

    .todo-check.checked {
        border-color: #2D1E17;
        color: #2D1E17;
        background: #f0ebe5;
    }

    .todo-text {
        flex: 1;
        font-size: 13.5px;
        color: #374151;
    }

    .todo-item.done .todo-text {
        text-decoration: line-through;
        color: #9aa5b8;
    }

    .todo-del {
        color: #ccc;
        text-decoration: none;
        transition: color 0.15s;
    }

    .todo-del:hover {
        color: #ef4444;
    }

    .todo-empty {
        text-align: center;
        color: #9ca3af;
        font-size: 13px;
        padding: 24px 0;
    }
</style>

<div class="dashboard-content">

    <div class="dashboard-header">
        <h2>Halo, <?= htmlspecialchars($_SESSION['username']) ?>!</h2>
        <p>
            <?php if ($isAdmin): ?>
                Selamat datang kembali, admin <?= htmlspecialchars($_SESSION['username']) ?>. Kelola berita dan user di
                sini.
            <?php else: ?>
                Selamat datang <?= htmlspecialchars($_SESSION['username']) ?>! Lihat artikel terbaru di bawah ini.
            <?php endif; ?>
        </p>
    </div>

    <?php if ($isAdmin): ?>
        <div class="stat-grid">
            <div class="stat-card">
                <div class="stat-icon" style="background: #f0e6d9;">
                    <i class="bi bi-journal-bookmark" style="color: #5c4033; font-size: 26px;"></i>
                </div>
                <div>
                    <div class="stat-number"><?= $total_berita ?></div>
                    <div class="stat-label">Total Artikel</div>
                </div>
            </div>
            <div class="stat-card dark">
                <div class="stat-icon" style="background: #3d2a1f;">
                    <i class="bi bi-envelope" style="color: #e8d5b8; font-size: 26px;"></i>
                </div>
                <div>
                    <div class="stat-number"><?= $total_laporan ?></div>
                    <div class="stat-label">Total Laporan</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: #f0e6d9;">
                    <i class="bi bi-person-gear" style="color: #5c4033; font-size: 26px;"></i>
                </div>
                <div>
                    <div class="stat-number"><?= $total_admin ?></div>
                    <div class="stat-label">Admin Aktif</div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="main-content">
        <div class="content-card">
            <div class="card-header-custom">
                <h2 style="margin:0; font-size:20px; font-weight:700; color:#483834;">Artikel Populer</h2>
                <div class="card-header-right">
                    <div class="dt-search-wrap">
                        <span>Cari:</span>
                        <input type="text" id="customSearch" placeholder="Cari artikel...">
                    </div>
                    <a href="?page=berita" class="btn-custom btn-custom-primary">Lihat Semua</a>
                </div>
            </div>

            <table id="artikelTable" class="custom-table" style="width:100%">
                <thead>
                    <tr>
                        <th style="width:50px">
                            <div class="th-inner"><span class="th-label">No</span></div>
                        </th>
                        <th style="min-width:150px">
                            <div class="th-inner">
                                <span class="th-label">Judul</span>
                                <button class="sort-btn" data-col="1">↕ Sort</button>
                            </div>
                        </th>
                        <th style="width:130px">
                            <div class="th-inner">
                                <span class="th-label">Author</span>
                                <button class="sort-btn" data-col="2">↕ Sort</button>
                            </div>
                        </th>
                        <th style="width:140px">
                            <div class="th-inner">
                                <span class="th-label">Tanggal</span>
                                <button class="sort-btn" data-col="3">↓ Terbaru</button>
                            </div>
                        </th>
                        <th style="width:90px; text-align:center;">
                            <div class="th-inner" style="justify-content:center;">
                                <span class="th-label">Aksi</span>
                            </div>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    while ($row = $berita_terbaru->fetch_assoc()):
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['title']) ?></td>
                            <td><?= htmlspecialchars($row['author']) ?></td>
                            <td><?= date('Y-m-d', strtotime($row['date'])) ?></td>
                            <td style="text-align:center;">
                                <a href="?page=detail_berita&id=<?= $row['id'] ?>" class="btn-detail-dash">Detail</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>

            <div class="dt-bottom-row">
                <div id="dt-info-custom"></div>
                <div id="dt-paging-custom"></div>
            </div>
        </div>

        <!-- TODO LIST -->
        <div class="todo-card">
            <div class="todo-header">
                <div class="todo-title">
                    <i class="bi bi-check2-square"></i> To-do List
                </div>
                <button class="todo-add-btn" onclick="toggleTodoInput()" title="Tambah tugas">+</button>
            </div>

            <form method="POST" action="?page=dashboard">
                <div class="todo-input-wrap" id="todoInputWrap">
                    <input type="text" name="todo_text" placeholder="Tambah tugas baru..." autofocus>
                    <button type="submit" name="tambah_todo">Tambah</button>
                </div>
            </form>

            <div class="todo-list">
                <?php if ($todos && $todos->num_rows > 0): ?>
                    <?php while ($t = $todos->fetch_assoc()): ?>
                        <div class="todo-item <?= $t['done'] ? 'done' : '' ?>">
                            <a href="?page=dashboard&todo_toggle=<?= $t['id'] ?>"
                                class="todo-check <?= $t['done'] ? 'checked' : '' ?>">
                                <i class="bi bi-check"></i>
                            </a>
                            <span class="todo-text"><?= htmlspecialchars($t['task']) ?></span>
                            <a href="?page=dashboard&todo_hapus=<?= $t['id'] ?>" class="todo-del"
                                onclick="return confirm('Hapus tugas ini?')">
                                <i class="bi bi-x"></i>
                            </a>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="todo-empty">
                        <i class="bi bi-inbox" style="font-size:32px; display:block; margin-bottom:8px; opacity:0.6;"></i>
                        Belum ada tugas
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        var sortState = { 3: 'desc' };

        var table = $('#artikelTable').DataTable({
            "pageLength": 10,
            "ordering": true,
            "searching": true,
            "paging": true,
            "info": true,
            "lengthChange": false,
            "dom": 'rt',
            "order": [[3, 'desc']],
            "language": {
                "info": "Menampilkan _START_–_END_ dari _TOTAL_ artikel",
                "infoEmpty": "Tidak ada data",
                "zeroRecords": "Tidak ada artikel yang cocok",
                "paginate": { "next": "Berikutnya", "previous": "Sebelumnya" }
            },
            "columnDefs": [
                { "orderable": false, "targets": [0, 4] }
            ]
        });


        $('[data-col="3"]').addClass('active-desc').text('↓ Terbaru');

        $('#customSearch').on('keyup', function () {
            table.search(this.value).draw();
        });

        $(document).on('click', '.sort-btn', function () {
            var col = parseInt($(this).data('col'));
            var current = sortState[col] || null;
            var next;

            if (col === 3) {
                if (current === null || current === 'asc') {
                    next = 'desc';
                } else {
                    next = 'asc';
                }
            } else {
                if (current === null || current === 'desc') {
                    next = 'asc';
                } else {
                    next = 'desc';
                }
            }

            $('.sort-btn').removeClass('active-asc active-desc').text('↕ Sort');
            $('[data-col="3"]').not(this.col === 3 ? this : '').text('↕ Sort');

            sortState[col] = next;

            if (next === 'asc') {
                var label = (col === 3) ? '↑ Lama' : '↑ A–Z';
                $(this).addClass('active-asc').text(label);
                table.order([col, 'asc']).draw();
            } else {
                var label = (col === 3) ? '↓ Terbaru' : '↓ Z–A';
                $(this).addClass('active-desc').text(label);
                table.order([col, 'desc']).draw();
            }
        });

        function moveParts() {
            var wrapper = $('#artikelTable').closest('.dataTables_wrapper');
            $('#dt-info-custom').empty().append(wrapper.find('.dataTables_info'));
            $('#dt-paging-custom').empty().append(wrapper.find('.dataTables_paginate'));
        }
        moveParts();

        table.on('draw', function () {
            var info = table.page.info();
            table.column(0, { search: 'applied', order: 'applied', page: 'applied' })
                .nodes()
                .each(function (cell, i) {
                    cell.innerHTML = info.start + i + 1;
                });
            moveParts();
        });
    });

    function toggleTodoInput() {
        const wrap = document.getElementById('todoInputWrap');
        wrap.classList.toggle('show');
        if (wrap.classList.contains('show')) {
            wrap.querySelector('input').focus();
        }
    }
</script>
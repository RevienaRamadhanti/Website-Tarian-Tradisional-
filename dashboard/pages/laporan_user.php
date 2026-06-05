<?php
// pages/laporan_user.php
include_once __DIR__ . "/../koneksi.php";

if ($_SESSION['level'] != 'admin') {
    header("Location: ?page=dashboard");
    exit;
}

if (isset($_GET['aksi']) && isset($_GET['id'])) {
    $aksi_id = (int) $_GET['id'];
    $aksi_status = $_GET['aksi'];
    $allowed_status = ['proses', 'selesai'];

    if (in_array($aksi_status, $allowed_status)) {
        $upd = $koneksi->prepare("UPDATE tb_laporan SET status = ? WHERE id = ?");
        $upd->bind_param("si", $aksi_status, $aksi_id);
        $upd->execute();
        $upd->close();
    }

    echo '<script>window.location.href="?page=laporan_user";</script>';
    exit;
}

$kategori_list = ['Pertanyaan Umum', 'Saran & Masukan', 'Kerja Sama', 'Laporan Konten', 'Lainnya'];
?>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<style>
    .content-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        border: 1px solid #f0f0f0;
        margin-left: 20px;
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

    .dt-search-wrap {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        color: #6b7280;
    }

    .dt-search-wrap input {
        border: 1.5px solid #e2d8d4;
        border-radius: 20px;
        padding: 7px 12px;
        font-size: 13px;
        color: #2D1E17;
        outline: none;
        width: 200px;
        transition: border-color 0.2s;
    }

    .dt-search-wrap input:focus {
        border-color: #7A6258;
        box-shadow: 0 0 0 3px rgba(45, 30, 23, 0.08);
    }

    /* ===== TABEL ===== */
    .custom-table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
    }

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

    table.dataTable thead th::before,
    table.dataTable thead th::after {
        display: none !important;
    }

    table.dataTable thead th {
        cursor: default !important;
    }

    .custom-table td {
        padding: 13px 14px;
        border-bottom: 1px solid #f0f0f0;
        vertical-align: middle;
        font-size: 13.5px;
        color: #374151;
        overflow: hidden;
    }

    .custom-table tr:hover td {
        background: #f9f9f9;
    }

    .dt-controls-row {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 14px;
    }

    .dt-length-wrap {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        color: #6b7280;
    }

    .dt-length-wrap select {
        appearance: none;
        -webkit-appearance: none;
        background-color: #fff;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24'%3E%3Cpath fill='%232D1E17' d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 8px center;
        border: 1.5px solid #e2d8d4;
        border-radius: 20px;
        padding: 6px 28px 6px 10px;
        font-size: 13px;
        color: #2D1E17;
        cursor: pointer;
        outline: none;
    }

    .dt-length-wrap select:focus {
        border-color: #7A6258;
        box-shadow: 0 0 0 3px rgba(45, 30, 23, 0.08);
    }

    .dt-bottom-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 14px;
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
        transition: all 0.15s ease;
        box-shadow: none !important;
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

    #laporanTable.dataTable {
        border-collapse: collapse !important;
        margin-top: 0 !important;
    }

    #laporanTable.dataTable.no-footer {
        border-bottom: none !important;
    }

    .badge-masuk {
        background: #dcfce7;
        color: #166534;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
        white-space: nowrap;
    }

    .badge-proses {
        background: #fef3c7;
        color: #92400e;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
        white-space: nowrap;
    }

    /* ===== TOMBOL AKSI ===== */
    .aksi-wrap {
        display: flex;
        flex-direction: column;
        gap: 5px;
        align-items: stretch;
        width: 100%;
    }

    .btn-aksi {
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 5px;
        transition: opacity 0.2s;
        white-space: nowrap;
        border: none;
        cursor: pointer;
        justify-content: center;
        box-sizing: border-box;
    }

    .btn-proses {
        background: #8B6B4A;
        color: #F5EDE0;
    }

    .btn-proses:hover {
        background: #7a5c3d;
        color: #F5EDE0;
    }

    .btn-selesai {
        background: #5C4033;
        color: #F5EDE0;
    }

    .btn-selesai:hover {
        background: #4a3128;
        color: #F5EDE0;
    }

    .btn-done {
        background: #f3f4f6;
        color: #9ca3af;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        cursor: not-allowed;
        white-space: nowrap;
        box-sizing: border-box;
    }

    .badge-tentang {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
        white-space: nowrap;
    }

    .badge-pertanyaan { background: #dbeafe; color: #1e40af; }
    .badge-saran      { background: #dcfce7; color: #166534; }
    .badge-kerjasama  { background: #f3e8ff; color: #6b21a8; }
    .badge-laporan    { background: #ffe4e6; color: #9f1239; }
    .badge-lainnya    { background: #f3f4f6; color: #6b7280; }
</style>

<div class="content-card">

    <div class="card-header-custom">
        <h6>Daftar Laporan User</h6>
        <div class="card-header-right">
            <div class="dt-search-wrap">
                <span>Cari:</span>
                <input type="text" id="customSearch" placeholder="Cari laporan...">
            </div>
        </div>
    </div>

    <!-- Hanya filter kategori, tanpa dropdown Tampilkan -->
    <div class="dt-controls-row">
        <div class="dt-length-wrap">
            <span>Kategori:</span>
            <select id="filterKategori">
                <option value="">Semua</option>
                <?php foreach ($kategori_list as $kat): ?>
                    <option value="<?= $kat ?>"><?= $kat ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <table id="laporanTable" class="custom-table" style="width:100%">
        <thead>
            <tr>
                <th style="width:50px">
                    <div class="th-inner"><span class="th-label">No</span></div>
                </th>
                <th style="min-width:120px">
                    <div class="th-inner">
                        <span class="th-label">Nama</span>
                        <button class="sort-btn" data-col="1">↕ Sort</button>
                    </div>
                </th>
                <th style="min-width:160px">
                    <div class="th-inner">
                        <span class="th-label">Email</span>
                        <button class="sort-btn" data-col="2">↕ Sort</button>
                    </div>
                </th>
                <th style="width:160px">
                    <div class="th-inner">
                        <span class="th-label">Tentang</span>
                        <button class="sort-btn" data-col="3">↕ Sort</button>
                    </div>
                </th>
                <th style="min-width:200px">
                    <div class="th-inner">
                        <span class="th-label">Pesan</span>
                    </div>
                </th>
                <th style="width:120px; text-align:center;">
                    <div class="th-inner" style="justify-content:center;">
                        <span class="th-label">Status</span>
                        <button class="sort-btn" data-col="5">↕ Sort</button>
                    </div>
                </th>
                <th style="width:140px; text-align:center; overflow:hidden;">
                    <div class="th-inner" style="justify-content:center;">
                        <span class="th-label">Aksi</span>
                    </div>
                </th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT * FROM tb_laporan WHERE status != 'selesai' ORDER BY created_at DESC";
            $result = $koneksi->query($sql);
            $no = 1;

            if ($result && $result->num_rows > 0):
                while ($row = $result->fetch_assoc()):
                    $status = $row['status'] ?? 'masuk';
                    $id = $row['id'];
                    $tentang = $row['tentang'] ?? '-';

                    $badge_tentang = 'badge-lainnya';
                    if ($tentang === 'Pertanyaan Umum')      $badge_tentang = 'badge-pertanyaan';
                    elseif ($tentang === 'Saran & Masukan')  $badge_tentang = 'badge-saran';
                    elseif ($tentang === 'Kerja Sama')       $badge_tentang = 'badge-kerjasama';
                    elseif ($tentang === 'Laporan Konten')   $badge_tentang = 'badge-laporan';
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['nama'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($row['email'] ?? '-') ?></td>
                        <td>
                            <span class="badge-tentang <?= $badge_tentang ?>">
                                <?= htmlspecialchars($tentang) ?>
                            </span>
                        </td>
                        <td style="max-width:200px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                            <?= htmlspecialchars(substr($row['pesan'] ?? '', 0, 80)) ?>...
                        </td>
                        <td style="text-align:center;">
                            <?php if ($status === 'masuk'): ?>
                                <span class="badge-masuk"><i class="bi bi-inbox"></i> Masuk</span>
                            <?php elseif ($status === 'proses'): ?>
                                <span class="badge-proses"><i class="bi bi-arrow-repeat"></i> Proses</span>
                            <?php endif; ?>
                        </td>
                        <td style="text-align:center; padding: 10px 8px; overflow:hidden;">
                            <div class="aksi-wrap">
                                <?php if ($status === 'masuk'): ?>
                                    <a href="?page=laporan_user&aksi=proses&id=<?= $id ?>" class="btn-aksi btn-proses"
                                        onclick="return confirm('Tandai sebagai Diproses?')">
                                        <i class="bi bi-arrow-repeat"></i> Proses
                                    </a>
                                <?php else: ?>
                                    <span class="btn-done"><i class="bi bi-arrow-repeat"></i> Proses</span>
                                <?php endif; ?>

                                <?php if ($status !== 'selesai'): ?>
                                    <a href="?page=laporan_user&aksi=selesai&id=<?= $id ?>" class="btn-aksi btn-selesai"
                                        onclick="return confirm('Tandai sebagai Selesai?')">
                                        <i class="bi bi-check-circle"></i> Selesai
                                    </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; else: ?>
                <tr>
                    <td colspan="7" class="text-center py-5">
                        <i class="bi bi-inbox" style="font-size:48px; color:#ddd;"></i><br><br>
                        Belum ada laporan dari user.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="dt-bottom-row">
        <div id="dt-info-laporan"></div>
        <div id="dt-paging-laporan">
            <div class="dataTables_wrapper">
                <div class="dataTables_paginate">
                    <button type="button" id="btnPrev" class="paginate_button previous disabled">Sebelumnya</button>
                    <button type="button" id="btnNext" class="paginate_button next">Berikutnya</button>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
    $(document).ready(function () {
        var sortState = {};

        var table = $('#laporanTable').DataTable({
            "pageLength": 10,
            "ordering": true,
            "searching": true,
            "paging": true,
            "info": true,
            "lengthChange": false,
            "dom": 'rt',
            "language": {
                "info": "Menampilkan _START_–_END_ dari _TOTAL_ data",
                "infoEmpty": "Tidak ada data",
                "zeroRecords": "Tidak ada data yang cocok"
            },
            "columnDefs": [
                { "orderable": false, "targets": [0, 4, 6] }
            ]
        });

        function updateCustomPagination() {
            var info = table.page.info();
            if (info.page === 0) {
                $('#btnPrev').addClass('disabled').css('cursor', 'default');
            } else {
                $('#btnPrev').removeClass('disabled').css('cursor', 'pointer');
            }
            if (info.page >= info.pages - 1) {
                $('#btnNext').addClass('disabled').css('cursor', 'default');
            } else {
                $('#btnNext').removeClass('disabled').css('cursor', 'pointer');
            }
        }

        function handlePagination(direction) {
            var info = table.page.info();
            var currentPage = info.page;
            if (direction === 'next' && currentPage < info.pages - 1) {
                table.page(currentPage + 1).draw('page');
            } else if (direction === 'prev' && currentPage > 0) {
                table.page(currentPage - 1).draw('page');
            }
        }

        $('#btnNext').on('click', function () { handlePagination('next'); });
        $('#btnPrev').on('click', function () { handlePagination('prev'); });

        $('#customSearch').on('keyup', function () {
            table.search(this.value).draw();
        });

        $('#filterKategori').on('change', function () {
            table.column(3).search(this.value).draw();
        });

        $(document).on('click', '.sort-btn', function () {
            var col = parseInt($(this).data('col'));
            var current = sortState[col] || null;
            var next = (current === null || current === 'desc') ? 'asc' : 'desc';

            $('.sort-btn').removeClass('active-asc active-desc').text('↕ Sort');
            sortState[col] = next;

            if (next === 'asc') {
                $(this).addClass('active-asc').text('↑ A–Z');
                table.order([col, 'asc']).draw();
            } else {
                $(this).addClass('active-desc').text('↓ Z–A');
                table.order([col, 'desc']).draw();
            }
        });

        function moveParts() {
            $('#dt-info-laporan').empty().append($('.dataTables_info'));
        }

        moveParts();
        updateCustomPagination();

        table.on('draw', function () {
            var info = table.page.info();
            table.column(0, { search: 'applied', order: 'applied', page: 'applied' })
                .nodes()
                .each(function (cell, i) {
                    cell.innerHTML = info.start + i + 1;
                });
            moveParts();
            updateCustomPagination();
        });
    });
</script>
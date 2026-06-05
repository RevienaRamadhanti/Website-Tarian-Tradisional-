<?php
if ($_SESSION['level'] != 'admin') {
    header("Location: ?page=dashboard");
    exit;
}

include_once __DIR__ . "/../koneksi.php";

if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];

    $self = $koneksi->query("SELECT id FROM tb_user2 WHERE username='"
        . $koneksi->real_escape_string($_SESSION['username']) . "'")->fetch_assoc();

    if ($self && $id == $self['id']) {
        header("Location: ?page=user&msg=self");
        exit;
    }

    $koneksi->query("DELETE FROM tb_user2 WHERE id=$id");
    header("Location: ?page=user&msg=hapus");
    exit;
}

$result = $koneksi->query("SELECT * FROM tb_user2 ORDER BY id DESC");
?>

<div class="content-card">
    <div class="card-header-custom">
        <h6><i class="bi bi-people me-2 text-primary"></i>Daftar User</h6>
        <a href="?page=form_tambah_user" class="btn btn-primary btn-sm btn-action">
            <i class="bi bi-plus-lg me-1"></i>Tambah User
        </a>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-<?= $_GET['msg'] == 'self' ? 'warning' : 'success' ?> alert-dismissible m-3 mb-0">
            <?php
            $msgs = [
                'tambah' => 'User berhasil ditambahkan!',
                'edit' => 'User berhasil diperbarui!',
                'hapus' => 'User berhasil dihapus!',
                'self' => 'Tidak dapat menghapus akun sendiri!',
            ];
            echo $msgs[$_GET['msg']] ?? '';
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th style="padding-left:20px; width:40px">No</th>
                    <th>Username</th>
                    <th>Level</th>
                    <th style="padding-right:20px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1;
                while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td style="padding-left:20px"><?= $no++ ?></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:32px;height:32px;border-radius:50%;background:#4f8ef7;
                                        display:flex;align-items:center;justify-content:center;
                                        color:white;font-weight:700;font-size:13px;">
                                    <?= strtoupper(substr($row['username'], 0, 1)) ?>
                                </div>
                                <?= htmlspecialchars($row['username']) ?>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-<?= $row['level'] == 'admin' ? 'warning text-dark' : 'secondary' ?>">
                                <?= ucfirst($row['level']) ?>
                            </span>
                        </td>
                        <td style="padding-right:20px">
                            <a href="?page=detail_user&id=<?= $row['id'] ?>" class="btn btn-info btn-action me-1">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="?page=form_edit_user&id=<?= $row['id'] ?>" class="btn btn-warning btn-action me-1">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="?page=user&hapus=<?= $row['id'] ?>" class="btn btn-danger btn-action"
                                onclick="return confirm('Yakin hapus user ini?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
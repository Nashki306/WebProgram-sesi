<?php
require_once 'auth.php';
require_once 'ui.php';
require_once 'koneksi.php';

$rows = [];
$queryError = null;
if ($conn) {
    try {
        $result = $conn->query('SELECT id, nim, nama, program_studi, email FROM mahasiswa ORDER BY id DESC');
        $rows = $result->fetch_all(MYSQLI_ASSOC);
    } catch (Throwable $exception) {
        $queryError = 'Data belum dapat ditampilkan. Pastikan tabel mahasiswa sudah tersedia di database.';
    }
} else {
    $queryError = $db_error;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f7f8fc"><title>CRUD Mahasiswa · WebLab</title><link rel="stylesheet" href="style.css?v=<?= time() ?>">
</head>
<body class="app-body">
<div class="app-shell">
    <?php app_topbar('CRUD Mahasiswa', 'Kelola data mahasiswa (Tambah, Edit, dan Hapus)', 'crud_mahasiswa'); ?>
    <div class="app-main">
        <main class="page-content">
            <section class="page-intro page-intro-row">
                <div>
                    <span class="eyebrow">CRUD DATA MANAGEMENT</span>
                    <h1>CRUD Mahasiswa</h1>
                    <p>Kelola data mahasiswa secara lengkap.</p>
                </div>
                <a class="button button-primary" href="form_mahasiswa.php?ref=crud"><?= app_icon('plus') ?> Tambah Mahasiswa</a>
            </section>

            <?php if (isset($_GET['created'])): ?><div class="alert alert-success" role="status"><?= app_icon('check') ?><span>Data mahasiswa berhasil ditambahkan.</span></div><?php endif; ?>
            <?php if (isset($_GET['updated'])): ?><div class="alert alert-success" role="status"><?= app_icon('check') ?><span>Data mahasiswa berhasil diperbarui.</span></div><?php endif; ?>
            <?php if (isset($_GET['deleted'])): ?><div class="alert alert-success" role="status"><?= app_icon('check') ?><span>Data mahasiswa berhasil dihapus.</span></div><?php endif; ?>
            <?php if (isset($_GET['error'])): ?><div class="alert alert-error" role="alert"><?= app_icon('shield') ?><span>Terjadi kesalahan saat memproses data. Silakan coba kembali.</span></div><?php endif; ?>

            <div class="alert hidden" id="crudAjaxAlert" role="status"></div>

            <?php if ($queryError): ?>
                <div class="alert alert-warning database-alert"><?= app_icon('database') ?><span><?= h($queryError) ?></span></div>
            <?php else: ?>
                <section class="panel-card table-panel">
                    <div class="table-toolbar">
                        <div>
                            <div class="table-title">Daftar Mahasiswa (CRUD Aktif)</div>
                            <p><span class="count-badge" id="totalBadge"><?= count($rows) ?></span> data tercatat &middot; <span id="ajaxStatus" class="ajax-status-text">Terhubung ke JSON API</span></p>
                        </div>
                        <label class="search-box">
                            <span><?= app_icon('search') ?></span>
                            <input type="search" id="crudSearchInput" placeholder="Cari nama, NIM, email..." autocomplete="off" aria-label="Cari data mahasiswa">
                        </label>
                    </div>

                    <div class="table-scroll">
                        <table class="data-table" id="crudStudentTable">
                            <thead>
                                <tr>
                                    <th style="width: 50px;">No.</th>
                                    <th>NIM</th>
                                    <th>Nama Mahasiswa</th>
                                    <th>Program Studi</th>
                                    <th>Email</th>
                                    <th class="table-action-col">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="crudStudentResult" data-csrf="<?= h(csrf_token()) ?>">
                            <?php if (count($rows) > 0): ?>
                                <?php foreach ($rows as $index => $row): ?>
                                    <tr data-row="1" data-id="<?= (int) $row['id'] ?>">
                                        <td class="row-number"><?= $index + 1 ?></td>
                                        <td><span class="nim-value"><?= h($row['nim']) ?></span></td>
                                        <td>
                                            <div class="student-cell">
                                                <span class="student-avatar"><?= h(function_exists('mb_substr') ? mb_strtoupper(mb_substr((string) $row['nama'], 0, 1, 'UTF-8'), 'UTF-8') : strtoupper(substr((string) $row['nama'], 0, 1))) ?></span>
                                                <strong><?= h($row['nama']) ?></strong>
                                            </div>
                                        </td>
                                        <td><?= h($row['program_studi']) ?></td>
                                        <td><a class="table-email" href="mailto:<?= h($row['email']) ?>"><?= h($row['email']) ?></a></td>
                                        <td class="table-action-cell">
                                            <div class="action-buttons">
                                                <a href="edit_mahasiswa.php?id=<?= (int) $row['id'] ?>&ref=crud" class="btn-action btn-edit" title="Edit Mahasiswa" aria-label="Edit <?= h($row['nama']) ?>">
                                                    <?= app_icon('edit') ?>
                                                </a>
                                                <form method="POST" action="hapus_mahasiswa.php" class="delete-form js-api-delete-form" data-id="<?= (int) $row['id'] ?>" data-nama="<?= h($row['nama']) ?>">
                                                    <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                                    <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                                                    <input type="hidden" name="ref" value="crud">
                                                    <button type="submit" class="btn-action btn-delete" title="Hapus Mahasiswa" aria-label="Hapus <?= h($row['nama']) ?>">
                                                        <?= app_icon('trash') ?>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="ajax-empty-cell">Belum ada data mahasiswa.</td>
                                </tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-footer">
                        <span>Menampilkan <strong id="visibleRows"><?= count($rows) ?></strong> data</span>
                        <span>Terhubung ke MySQL &amp; JSON API <i class="status-dot"></i></span>
                    </div>
                </section>
            <?php endif; ?>

            <div class="table-tip">
                <?= app_icon('shield') ?>
                <p><strong>Info CRUD Mahasiswa:</strong> Pencarian dan hapus data diproses secara asynchronous melalui endpoint JSON API (<code>api/mahasiswa/</code>).</p>
            </div>
        </main>
        <?php app_footer(); ?>
    </div>
</div>
<script src="app.js?v=<?= time() ?>"></script>
</body>
</html>

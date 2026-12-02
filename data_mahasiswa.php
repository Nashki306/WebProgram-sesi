<?php
require_once 'auth.php';
require_once 'ui.php';
require_once 'koneksi.php';

$dbReady = (bool) $conn;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f7f8fc"><title>Data Mahasiswa · WebLab</title><link rel="stylesheet" href="style.css?v=<?= time() ?>">
</head>
<body class="app-body">
<div class="app-shell">
    <?php app_topbar('Data Mahasiswa', 'Kelola dan telusuri data mahasiswa'); ?>
    <div class="app-main">
        <main class="page-content">
            <section class="page-intro">
                <div>
                    <span class="eyebrow">DATA MANAGEMENT</span>
                    <h1>Data Mahasiswa</h1>
                    <p>Daftar data mahasiswa yang tersimpan di database.</p>
                </div>
            </section>

            <?php if (isset($_GET['created'])): ?><div class="alert alert-success" role="status"><?= app_icon('check') ?><span>Data mahasiswa berhasil ditambahkan.</span></div><?php endif; ?>

            <?php if (!$dbReady): ?>
                <div class="alert alert-warning database-alert"><?= app_icon('database') ?><span><?= h($db_error) ?> Jika database belum dibuat, impor file <strong>database.sql</strong> yang disertakan dalam paket.</span></div>
            <?php else: ?>
                <section class="panel-card table-panel">
                    <div class="table-toolbar">
                        <div>
                            <div class="table-title">Daftar mahasiswa</div>
                            <p><span class="count-badge" id="totalBadge">0</span> data tercatat &middot; <span id="ajaxStatus" class="ajax-status-text">Menyiapkan data...</span></p>
                        </div>
                        <label class="search-box">
                            <span><?= app_icon('search') ?></span>
                            <input type="search" id="searchInput" placeholder="Cari nama, NIM, email..." autocomplete="off" aria-label="Cari data mahasiswa">
                        </label>
                    </div>
                    <div class="table-scroll">
                        <table class="data-table" id="ajaxStudentTable">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>NIM</th>
                                    <th>Nama mahasiswa</th>
                                    <th>Program studi</th>
                                    <th>Email</th>
                                </tr>
                            </thead>
                            <tbody id="studentResult" data-ajax-mode="view" data-autoload="true">
                                <tr>
                                    <td colspan="5" class="ajax-loading-cell">Memuat data mahasiswa...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="table-footer">
                        <span>Menampilkan <strong id="visibleRows">0</strong> data</span>
                        <span>Terhubung ke MySQL via AJAX <i class="status-dot"></i></span>
                    </div>
                </section>
            <?php endif; ?>

            <div class="table-tip"><?= app_icon('shield') ?><p><strong>Catatan:</strong> Data ditampilkan sesuai isi database dan diperbarui langsung melalui AJAX tanpa full page reload.</p></div>
        </main>
        <?php app_footer(); ?>
    </div>
</div>
<script src="app.js?v=<?= time() ?>"></script>
</body>
</html>

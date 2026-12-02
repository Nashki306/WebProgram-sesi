<?php
require_once "koneksi.php";
require_once "ui.php";

header("Content-Type: text/html; charset=utf-8");

$keyword = trim((string) ($_GET["q"] ?? ""));
$mode = ($_GET["mode"] ?? "view") === "crud" ? "crud" : "view";
$colspan = $mode === "crud" ? 6 : 5;

if (!$conn) {
    echo '<tr><td colspan="' . $colspan . '">Koneksi database gagal: ' . h($db_error ?? "Unknown error") . '</td></tr>';
    exit;
}

try {
    if ($keyword !== "") {
        $search = "%" . $keyword . "%";
        $stmt = $conn->prepare(
            "SELECT id, nim, nama, program_studi, email
             FROM mahasiswa
             WHERE nim LIKE ?
                OR nama LIKE ?
                OR program_studi LIKE ?
                OR email LIKE ?
             ORDER BY id DESC"
        );
        $stmt->bind_param("ssss", $search, $search, $search, $search);
        $stmt->execute();
        $result = $stmt->get_result();
        $rows = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
    } else {
        $result = $conn->query(
            "SELECT id, nim, nama, program_studi, email
             FROM mahasiswa
             ORDER BY id DESC"
        );
        $rows = $result->fetch_all(MYSQLI_ASSOC);
    }
} catch (Throwable $e) {
    echo '<tr><td colspan="' . $colspan . '">Gagal mengambil data mahasiswa.</td></tr>';
    exit;
}

if (count($rows) > 0):
    foreach ($rows as $index => $row):
        $initial = function_exists("mb_substr")
            ? mb_strtoupper(mb_substr((string) $row["nama"], 0, 1, "UTF-8"), "UTF-8")
            : strtoupper(substr((string) $row["nama"], 0, 1));
        ?>
        <tr data-row="1">
            <td class="row-number"><?= $index + 1 ?></td>
            <td><span class="nim-value"><?= h($row["nim"]) ?></span></td>
            <td>
                <div class="student-cell">
                    <span class="student-avatar"><?= h($initial) ?></span>
                    <strong><?= h($row["nama"]) ?></strong>
                </div>
            </td>
            <td><?= h($row["program_studi"]) ?></td>
            <td><a class="table-email" href="mailto:<?= h($row["email"]) ?>"><?= h($row["email"]) ?></a></td>
            <?php if ($mode === "crud"): ?>
                <td class="table-action-cell">
                    <div class="action-buttons">
                        <a href="edit_mahasiswa.php?id=<?= (int) $row["id"] ?>&ref=crud" class="btn-action btn-edit" title="Edit Mahasiswa" aria-label="Edit <?= h($row["nama"]) ?>">
                            <?= app_icon("edit") ?>
                        </a>
                        <form method="POST" action="hapus_mahasiswa.php" class="delete-form" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data mahasiswa <?= h(addslashes($row["nama"])) ?>?');">
                            <input type="hidden" name="id" value="<?= (int) $row["id"] ?>">
                            <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                            <input type="hidden" name="ref" value="crud">
                            <button type="submit" class="btn-action btn-delete" title="Hapus Mahasiswa" aria-label="Hapus <?= h($row["nama"]) ?>">
                                <?= app_icon("trash") ?>
                            </button>
                        </form>
                    </div>
                </td>
            <?php endif; ?>
        </tr>
        <?php
    endforeach;
else:
    ?>
    <tr>
        <td colspan="<?= $colspan ?>" class="ajax-empty-cell">Data mahasiswa tidak ditemukan.</td>
    </tr>
    <?php
endif;


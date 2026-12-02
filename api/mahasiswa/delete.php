<?php
require_once "../../koneksi.php";
require_once "../../config/response.php";

requireHttpMethod(["POST", "DELETE"]);
requireDatabaseConnection($conn, $db_error);

$input = getApiInput();
$id = (int) ($input["id"] ?? $_GET["id"] ?? 0);

if ($id <= 0) {
    sendJson(400, false, "ID mahasiswa tidak valid");
}

try {
    $check = $conn->prepare(
        "SELECT id, foto, audio, dokumen FROM mahasiswa WHERE id = ? LIMIT 1"
    );
    $check->bind_param("i", $id);
    $check->execute();
    $existing = $check->get_result()->fetch_assoc();
    $check->close();

    if (!$existing) {
        sendJson(404, false, "Mahasiswa tidak ditemukan");
    }

    $stmt = $conn->prepare(
        "DELETE FROM mahasiswa WHERE id = ?"
    );
    $stmt->bind_param("i", $id);

    if (!$stmt->execute()) {
        $stmt->close();
        sendJson(500, false, "Data mahasiswa gagal dihapus");
    }
    $stmt->close();

    $mediaPaths = [
        "foto" => "../../uploads/images/",
        "audio" => "../../uploads/audio/",
        "dokumen" => "../../uploads/documents/"
    ];
    foreach ($mediaPaths as $field => $dir) {
        if (!empty($existing[$field]) && file_exists($dir . $existing[$field])) {
            @unlink($dir . $existing[$field]);
        }
    }

    sendJson(200, true, "Data mahasiswa berhasil dihapus");
} catch (Throwable $e) {
    sendJson(500, false, "Terjadi kesalahan saat menghapus data mahasiswa");
}


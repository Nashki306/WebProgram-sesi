<?php
require_once "../../koneksi.php";
require_once "../../config/response.php";

requireHttpMethod(["GET"]);
requireDatabaseConnection($conn, $db_error);

$id = (int) ($_GET["id"] ?? 0);

if ($id <= 0) {
    sendJson(400, false, "ID mahasiswa tidak valid");
}

try {
    $stmt = $conn->prepare(
        "SELECT id, nim, nama, program_studi, email
         FROM mahasiswa
         WHERE id = ?
         LIMIT 1"
    );
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();
    $mahasiswa = $result->fetch_assoc();
    $stmt->close();

    if (!$mahasiswa) {
        sendJson(404, false, "Mahasiswa tidak ditemukan");
    }

    sendJson(
        200,
        true,
        "Detail mahasiswa berhasil diambil",
        $mahasiswa
    );
} catch (Throwable $e) {
    sendJson(500, false, "Gagal mengambil detail mahasiswa");
}


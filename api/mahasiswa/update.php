<?php
require_once "../../koneksi.php";
require_once "../../config/response.php";

requireHttpMethod(["POST", "PUT", "PATCH"]);
requireDatabaseConnection($conn, $db_error);

$input = getApiInput();
$id = (int) ($input["id"] ?? $_GET["id"] ?? 0);

if ($id <= 0) {
    sendJson(400, false, "ID mahasiswa tidak valid");
}

$data = validateMahasiswaInput($input);

try {
    $check = $conn->prepare(
        "SELECT id FROM mahasiswa WHERE id = ? LIMIT 1"
    );
    $check->bind_param("i", $id);
    $check->execute();

    if (!$check->get_result()->fetch_assoc()) {
        $check->close();
        sendJson(404, false, "Mahasiswa tidak ditemukan");
    }
    $check->close();

    $dupCheck = $conn->prepare(
        "SELECT id FROM mahasiswa WHERE nim = ? AND id != ? LIMIT 1"
    );
    $dupCheck->bind_param("si", $data["nim"], $id);
    $dupCheck->execute();

    if ($dupCheck->get_result()->fetch_assoc()) {
        $dupCheck->close();
        sendJson(400, false, "NIM sudah digunakan mahasiswa lain");
    }
    $dupCheck->close();

    $stmt = $conn->prepare(
        "UPDATE mahasiswa
         SET nim = ?, nama = ?, program_studi = ?, email = ?
         WHERE id = ?"
    );
    $stmt->bind_param(
        "ssssi",
        $data["nim"],
        $data["nama"],
        $data["program_studi"],
        $data["email"],
        $id
    );

    if (!$stmt->execute()) {
        $stmt->close();
        sendJson(500, false, "Data mahasiswa gagal diperbarui");
    }
    $stmt->close();

    sendJson(200, true, "Data mahasiswa berhasil diperbarui");
} catch (Throwable $e) {
    sendJson(500, false, "Terjadi kesalahan saat memperbarui data mahasiswa");
}


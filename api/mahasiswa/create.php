<?php
require_once "../../koneksi.php";
require_once "../../config/response.php";

requireHttpMethod(["POST"]);
requireDatabaseConnection($conn, $db_error);

$input = getApiInput();
$data = validateMahasiswaInput($input);

try {
    $check = $conn->prepare(
        "SELECT id FROM mahasiswa WHERE nim = ? LIMIT 1"
    );
    $check->bind_param("s", $data["nim"]);
    $check->execute();

    if ($check->get_result()->fetch_assoc()) {
        $check->close();
        sendJson(400, false, "NIM sudah terdaftar");
    }
    $check->close();

    $stmt = $conn->prepare(
        "INSERT INTO mahasiswa (nim, nama, program_studi, email)
         VALUES (?, ?, ?, ?)"
    );
    $stmt->bind_param(
        "ssss",
        $data["nim"],
        $data["nama"],
        $data["program_studi"],
        $data["email"]
    );

    if (!$stmt->execute()) {
        $stmt->close();
        sendJson(500, false, "Data mahasiswa gagal ditambahkan");
    }

    $newId = $stmt->insert_id;
    $stmt->close();

    sendJson(
        201,
        true,
        "Mahasiswa berhasil ditambahkan",
        ["id" => $newId]
    );
} catch (Throwable $e) {
    sendJson(500, false, "Terjadi kesalahan saat menyimpan data mahasiswa");
}


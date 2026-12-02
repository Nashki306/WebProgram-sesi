<?php
require_once "../../koneksi.php";
require_once "../../config/response.php";

requireHttpMethod(["GET"]);
requireDatabaseConnection($conn, $db_error);

$keyword = trim((string) ($_GET["q"] ?? ""));
$prodi = trim((string) ($_GET["program_studi"] ?? ""));

try {
    if ($keyword !== "" || $prodi !== "") {
        $sql = "SELECT id, nim, nama, program_studi, email FROM mahasiswa WHERE 1=1";
        $types = "";
        $params = [];

        if ($keyword !== "") {
            $search = "%" . $keyword . "%";
            $sql .= " AND (nim LIKE ? OR nama LIKE ? OR program_studi LIKE ? OR email LIKE ?)";
            $types .= "ssss";
            array_push($params, $search, $search, $search, $search);
        }

        if ($prodi !== "") {
            $sql .= " AND program_studi = ?";
            $types .= "s";
            $params[] = $prodi;
        }

        $sql .= " ORDER BY id DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        $mahasiswa = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
    } else {
        $result = $conn->query(
            "SELECT id, nim, nama, program_studi, email
             FROM mahasiswa
             ORDER BY id DESC"
        );
        $mahasiswa = $result->fetch_all(MYSQLI_ASSOC);
    }

    sendJson(
        200,
        true,
        "Data mahasiswa berhasil diambil",
        $mahasiswa
    );
} catch (Throwable $e) {
    sendJson(500, false, "Gagal mengambil data mahasiswa");
}


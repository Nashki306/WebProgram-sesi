<?php

/**
 * Mengirim HTTP response berformat JSON yang konsisten dan menghentikan eksekusi.
 */
function sendJson(
    int $statusCode,
    bool $success,
    string $message,
    $data = null
): void {
    http_response_code($statusCode);

    header("Content-Type: application/json; charset=utf-8");

    $response = [
        "success" => $success,
        "message" => $message
    ];

    if ($data !== null) {
        $response["data"] = $data;
    }

    echo json_encode(
        $response,
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
    );

    exit;
}

/**
 * Memastikan HTTP method sesuai dengan yang diizinkan oleh endpoint.
 */
function requireHttpMethod(array $allowedMethods): string
{
    $method = strtoupper($_SERVER["REQUEST_METHOD"] ?? "GET");
    if (!in_array($method, $allowedMethods, true)) {
        sendJson(405, false, "Method tidak diizinkan");
    }
    return $method;
}

/**
 * Memastikan koneksi MySQL siap digunakan oleh endpoint API.
 */
function requireDatabaseConnection($conn, ?string $dbError): void
{
    if (!$conn) {
        sendJson(500, false, $dbError ?: "Koneksi database gagal");
    }
}

/**
 * Mengambil input request dari form POST ($_POST) atau body JSON/x-www-form-urlencoded.
 */
function getApiInput(): array
{
    if (!empty($_POST)) {
        return $_POST;
    }

    $rawBody = file_get_contents("php://input");
    if (!is_string($rawBody) || trim($rawBody) === "") {
        return [];
    }

    $contentType = $_SERVER["CONTENT_TYPE"] ?? "";
    if (stripos($contentType, "application/json") !== false) {
        $decoded = json_decode($rawBody, true);
        return is_array($decoded) ? $decoded : [];
    }

    parse_str($rawBody, $parsed);
    return is_array($parsed) ? $parsed : [];
}

/**
 * Memvalidasi dan menormalisasi field teks mahasiswa untuk operasi CREATE & UPDATE.
 */
function validateMahasiswaInput(array $input): array
{
    $data = [
        "nim" => trim((string) ($input["nim"] ?? "")),
        "nama" => trim((string) ($input["nama"] ?? "")),
        "program_studi" => trim((string) ($input["program_studi"] ?? "")),
        "email" => trim((string) ($input["email"] ?? ""))
    ];

    if ($data["nim"] === "" || $data["nama"] === "" || $data["program_studi"] === "" || $data["email"] === "") {
        sendJson(400, false, "NIM, nama, program_studi, dan email wajib diisi");
    }

    if (!filter_var($data["email"], FILTER_VALIDATE_EMAIL)) {
        sendJson(400, false, "Format email tidak valid");
    }

    if (
        strlen($data["nim"]) > 20 ||
        strlen($data["nama"]) > 100 ||
        strlen($data["program_studi"]) > 100 ||
        strlen($data["email"]) > 100
    ) {
        sendJson(400, false, "Panjang input melebihi batas kolom database");
    }

    return $data;
}


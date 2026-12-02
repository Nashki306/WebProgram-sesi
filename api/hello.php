<?php
require_once "../config/response.php";

sendJson(
    200,
    true,
    "Mahasiswa API aktif",
    [
        "module" => "API Fundamentals",
        "version" => "1.0"
    ]
);


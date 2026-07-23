<?php

header("Content-Type: application/json");

$koneksi = mysqli_connect(
    "localhost",
    "root",
    "",
    "belajar_api"
);

if (!$koneksi) {
    die(json_encode([
        "status" => "error",
        "message" => "Koneksi database gagal"
    ]));
}

$query = mysqli_query($koneksi, "SELECT * FROM users");

$data = [];

while ($row = mysqli_fetch_assoc($query)) {
    $data[] = $row;
}

echo json_encode($data, JSON_PRETTY_PRINT);

mysqli_close($koneksi);

?>
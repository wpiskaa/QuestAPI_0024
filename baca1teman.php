<?php
include_once "koneksi.php";

header('Content-Type: application/json');

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    $result = mysqli_query($koneksi, "SELECT * FROM teman WHERE id = $id");

    if ($result && mysqli_num_rows($result) > 0) {
        $siswa = mysqli_fetch_assoc($result);
        echo json_encode($siswa);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Data tidak ditemukan']);
    }
} else {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid ID']);
}

mysqli_close($koneksi);
?>

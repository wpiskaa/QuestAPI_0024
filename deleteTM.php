<?php
include_once "koneksi.php";

header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    $query = mysqli_query($koneksi, "DELETE FROM teman WHERE id = $id");

    if ($query && mysqli_affected_rows($koneksi) > 0) {
        http_response_code(200);
        echo json_encode(['message' => 'Data berhasil dihapus']);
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

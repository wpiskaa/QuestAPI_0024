<?php
include_once "koneksi.php";

header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    $inputData = json_decode(file_get_contents('php://input'), true);

    if ($inputData !== null) {
        $nama   = isset($inputData['nama']) ? mysqli_real_escape_string($koneksi, $inputData['nama']) : '';
        $alamat = isset($inputData['alamat']) ? mysqli_real_escape_string($koneksi, $inputData['alamat']) : '';
        $telpon = isset($inputData['telpon']) ? mysqli_real_escape_string($koneksi, $inputData['telpon']) : '';

        $query = mysqli_query($koneksi, "UPDATE teman SET nama = '$nama', alamat = '$alamat', telpon = '$telpon' WHERE id = $id");

        if ($query) {
            http_response_code(200);
            echo json_encode(['message' => 'Data berhasil di-update']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Gagal mengupdate data']);
        }
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid JSON data']);
    }
} else {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid ID']);
}

mysqli_close($koneksi);
?>

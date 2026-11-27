<?php
include_once "koneksi.php";

header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

$json = file_get_contents('php://input');
$data = json_decode($json, true);

$nama   = isset($data['nama']) ? mysqli_real_escape_string($koneksi, $data['nama']) : '';
$alamat = isset($data['alamat']) ? mysqli_real_escape_string($koneksi, $data['alamat']) : '';
$telpon = isset($data['telpon']) ? mysqli_real_escape_string($koneksi, $data['telpon']) : '';

if (empty($nama) || empty($alamat) || empty($telpon)) {
    http_response_code(400);
    echo json_encode(['error' => 'Data tidak boleh kosong']);
    exit;
}

$query = mysqli_query($koneksi, "INSERT INTO teman (nama, alamat, telpon) VALUES ('$nama', '$alamat', '$telpon')");

if ($query && mysqli_affected_rows($koneksi) > 0) {
    http_response_code(200);
    echo json_encode(['message' => 'Data berhasil ditambahkan']);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Gagal menambahkan data']);
}

mysqli_close($koneksi);
?>

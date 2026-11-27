<?php
include_once "koneksi.php";

header('Content-Type: application/json');

$result = mysqli_query($koneksi, "SELECT * FROM teman ORDER BY nama ASC");
$json = array();

while ($row = mysqli_fetch_assoc($result)) {
    $json[] = $row;
}

echo json_encode($json);
mysqli_close($koneksi);
?>

<?php
include 'koneksi.api';

header('content-type: application/json');

$query = mysqli_query($conn, "SELECT * FROM Motul ORDER BY id DESC");
$data = mysqli_fetch_all($query, MYSQLI_ASSOC);

echo json_encode($data);

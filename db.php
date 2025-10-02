<?php
$conn = new mysqli("localhost", "root", "", "kasirtoko");
if ($conn->connect_error) {
    die("koneksi gagal: " . $conn->connect_error);
}
?>
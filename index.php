<?php
session_start();

$nama = "";
$id = "";

$sumber = $_GET['sumber'] ?? '';

if ($sumber == "session") {

    $nama = $_SESSION['nama'] ?? "";
    $id = $_SESSION['id'] ?? "";

} elseif ($sumber == "cookies") {

    $nama = $_COOKIE['nama'] ?? "";
    $id = $_COOKIE['id'] ?? "";

} elseif ($sumber == "mysql") {

    $conn = new mysqli("localhost", "root", "", "form");

    if ($conn->connect_error) {
        die("Database connection failed");
    }

    $result = $conn->query(
        "SELECT nama, id_pelajar FROM permohonan WHERE rekod_id = 1"
    );

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();

        $nama = $row['nama'];
        $id = $row['id_pelajar'];
    }

    $conn->close();

} else {

    $nama = $_SESSION['nama'] ?? "";
    $id = $_SESSION['id'] ?? "";

}

require "borang.view.php";
?>
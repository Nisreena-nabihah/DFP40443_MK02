<?php
session_start();

$nama = "";
$id = "";
$errors = $_SESSION['validation_errors'] ?? [];
$oldInput = $_SESSION['old_input'] ?? [];
unset($_SESSION['validation_errors'], $_SESSION['old_input']);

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

if (array_key_exists('nama', $oldInput)) {
    $nama = $oldInput['nama'];
}

if (array_key_exists('id', $oldInput)) {
    $id = $oldInput['id'];
}

require "borang.view.php";
?>
<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit();
}

$nama = trim($_POST['nama'] ?? '');
$id = trim($_POST['id'] ?? '');

$errors = [];

if ($nama === '') {
    $errors['nama'] = 'Nama wajib diisi.';
}

if ($id === '') {
    $errors['id'] = 'ID wajib diisi.';
}

if ($errors) {
    $_SESSION['validation_errors'] = $errors;
    $_SESSION['old_input'] = [
        'nama' => $nama,
        'id' => $id,
    ];

    header("Location: index.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "form");

if ($conn->connect_error) {
    die("Database connection failed");
}

$stmt = $conn->prepare(
    "INSERT INTO permohonan (rekod_id, nama, id_pelajar)
     VALUES (1, ?, ?)
     ON DUPLICATE KEY UPDATE
     nama = VALUES(nama),
     id_pelajar = VALUES(id_pelajar)"
);

$stmt->bind_param("ss", $nama, $id);

if (!$stmt->execute()) {
    die("Failed to save data");
}

$stmt->close();
$conn->close();

// Simpan dalam Session
$_SESSION['nama'] = $nama;
$_SESSION['id'] = $id;

// Simpan dalam Cookies selama 2 minit
setcookie("nama", $nama, time() + 120, "/");
setcookie("id", $id, time() + 120, "/");

// Kembali ke borang
header("Location: index.php");
exit();
?>
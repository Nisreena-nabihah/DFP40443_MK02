<?php

session_start();

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit();
}

$nama = trim($_POST['nama']);
$student_id = trim($_POST['student_id']);

if (empty($nama) || empty($student_id))
{
    $_SESSION['error'] = "Nama dan ID wajib diisi.";
    header("Location: index.php");
    exit();
}

/* SESSION */
$_SESSION['nama'] = $nama;
$_SESSION['student_id'] = $student_id;

/* COOKIE */
setcookie("nama", $nama, time() + 3600, "/");
setcookie("student_id", $student_id, time() + 3600, "/");

/* MYSQL */
$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "form"
);

if (!$conn)
{
    die("Sambungan database gagal.");
}

$sql = "INSERT INTO information(name, student_id)
        VALUES('$nama', '$student_id')";

$result = mysqli_query($conn, $sql);

if (!$result)
{
    die("Ralat: " . mysqli_error($conn));
}

mysqli_close($conn);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Maklumat Disimpan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="alert alert-success">
        Data berjaya disimpan.
    </div>

    <div class="card">
        <div class="card-body">

            <p>
                <strong>Nama:</strong>
                <?php echo $nama; ?>
            </p>

            <p>
                <strong>ID:</strong>
                <?php echo $student_id; ?>
            </p>

            <p>
                <strong>Session:</strong>
                <?php echo $_SESSION['nama']; ?>
                (<?php echo $_SESSION['student_id']; ?>)
            </p>

            <p>
                <strong>Cookie:</strong>
                <?php echo $_COOKIE['nama'] ?? $nama; ?>
                (<?php echo $_COOKIE['student_id'] ?? $student_id; ?>)
            </p>

            <p>
                <strong>MySQL:</strong>
                Data berjaya disimpan ke database form.
            </p>

        </div>
    </div>

    <a href="index.php" class="btn btn-secondary mt-3">
        Kembali
    </a>

</div>

</body>
</html>
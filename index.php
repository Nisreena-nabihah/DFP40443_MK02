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
?>

<!DOCTYPE html>
<html>
<head>
    <title>Borang Permohonan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

    <div class="text-end mb-4">

        <a href="index.php?sumber=session"
           class="btn btn-primary">
            Session
        </a>

        <a href="index.php?sumber=cookies"
           class="btn btn-warning">
            Cookies
        </a>

        <a href="index.php?sumber=mysql"
           class="btn btn-success">
            MySQL
        </a>

    </div>

    <h2 class="text-center mb-4">
        Borang Permohonan
    </h2>

    <form action="proses.php" method="POST">

        <div class="mb-3">
            <label class="form-label">Nama</label>

            <input type="text"
                   name="nama"
                   class="form-control"
                   value="<?php echo htmlspecialchars($nama, ENT_QUOTES, 'UTF-8'); ?>"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">ID</label>

            <input type="text"
                   name="id"
                   class="form-control"
                   value="<?php echo htmlspecialchars($id, ENT_QUOTES, 'UTF-8'); ?>"
                   required>
        </div>

        <button type="submit" class="btn btn-primary">
            Submit
        </button>

    </form>

</div>

</body>
</html>
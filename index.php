<?php

session_start();

$error = "";

if(isset($_SESSION['error']))
{
    $error = $_SESSION['error'];
    unset($_SESSION['error']);
}

?>

<!DOCTYPE html>
<html>
<head>

    <title>Borang Permohonan Stiker Kenderaan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

    <div class="d-flex justify-content-end mb-3">

        <button type="button" class="btn btn-primary me-2">
            Session
        </button>

        <button type="button" class="btn btn-success me-2">
            Cookies
        </button>

        <button type="button" class="btn btn-dark">
            MySQL
        </button>

    </div>

    <div class="card shadow">

        <div class="card-header text-center">
            <h2>Borang Permohonan Stiker Kenderaan</h2>
        </div>

        <div class="card-body">

            <form action="proses.php" method="POST">

                <div class="mb-3">

                    <label class="form-label">
                        Nama *
                    </label>

                    <input
                        type="text"
                        name="nama"
                        class="form-control"
                        required>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        ID *
                    </label>

                    <input
                        type="text"
                        name="student_id"
                        class="form-control"
                        required>

                </div>

                <div class="text-danger mb-3">
                    <?php echo $error; ?>
                </div>

                <button type="submit" class="btn btn-primary">
                    Hantar
                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>
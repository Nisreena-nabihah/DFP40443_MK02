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
            <label for="nama" class="form-label">
                Nama <span class="text-danger" aria-hidden="true">*</span>
            </label>

            <input type="text"
                   id="nama"
                   name="nama"
                   class="form-control<?php echo isset($errors['nama']) ? ' is-invalid' : ''; ?>"
                   required
                   aria-invalid="<?php echo isset($errors['nama']) ? 'true' : 'false'; ?>"
                   <?php if (isset($errors['nama'])): ?>aria-describedby="nama-error"<?php endif; ?>
                   value="<?php echo htmlspecialchars($nama, ENT_QUOTES, 'UTF-8'); ?>">
            <?php if (isset($errors['nama'])): ?>
                <div id="nama-error" class="invalid-feedback">
                    <?php echo htmlspecialchars($errors['nama'], ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label for="id" class="form-label">
                ID <span class="text-danger" aria-hidden="true">*</span>
            </label>

            <input type="text"
                   id="id"
                   name="id"
                   class="form-control<?php echo isset($errors['id']) ? ' is-invalid' : ''; ?>"
                   required
                   aria-invalid="<?php echo isset($errors['id']) ? 'true' : 'false'; ?>"
                   <?php if (isset($errors['id'])): ?>aria-describedby="id-error"<?php endif; ?>
                   value="<?php echo htmlspecialchars($id, ENT_QUOTES, 'UTF-8'); ?>">
            <?php if (isset($errors['id'])): ?>
                <div id="id-error" class="invalid-feedback">
                    <?php echo htmlspecialchars($errors['id'], ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>
        </div>

        <button type="submit" class="btn btn-primary">
            Submit
        </button>

    </form>

</div>

</body>
</html>
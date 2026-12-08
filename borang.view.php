
<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Borang Permohonan Peminjaman Laptop</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">
</head>

<body>

<div class="container mt-4">

    <div class="d-flex justify-content-end gap-2 mb-4">

        <a href="index.php?papar=session"
        class="btn btn-primary">
            Session
        </a>

        <a href="index.php?papar=cookies"
        class="btn btn-success">
            Cookies
        </a>

        <a href="index.php?papar=mysql"
        class="btn btn-dark">
            MySQL
        </a>

    </div>

    <h2 class="text-center">
        BORANG PERMOHONAN
    </h2>

    <h5 class="text-center mb-4">
        Peminjaman Laptop
    </h5>

    <?php if ($berjaya == '1') { ?>

        <div class="alert alert-success">
            Permohonan berjaya disimpan!
        </div>

    <?php } ?>

    <form action="proses.php" method="POST" novalidate>

        <div class="mb-3">

            <label class="form-label">
                Nama Penuh
                <span class="text-danger">*</span>
            </label>

            <input type="text"
            name="nama"
            class="form-control"
            value="<?= paparData($data['nama']) ?>">

            <?php if (isset($errors['nama'])) { ?>
                <div class="text-danger">
                    <?= $errors['nama'] ?>
                </div>
            <?php } ?>

        </div>

        <div class="mb-3">

            <label class="form-label">
                Nombor Kad Pengenalan
                <span class="text-danger">*</span>
            </label>

            <input type="text"
            name="no_ic"
            class="form-control"
            value="<?= paparData($data['no_ic']) ?>">

            <?php if (isset($errors['no_ic'])) { ?>
                <div class="text-danger">
                    <?= $errors['no_ic'] ?>
                </div>
            <?php } ?>

        </div>

        <div class="mb-3">

            <label class="form-label">
                E-mel
                <span class="text-danger">*</span>
            </label>

            <input type="text"
            name="email"
            class="form-control"
            value="<?= paparData($data['email']) ?>">

            <?php if (isset($errors['email'])) { ?>
                <div class="text-danger">
                    <?= $errors['email'] ?>
                </div>
            <?php } ?>

        </div>

        <div class="mb-3">

            <label class="form-label">
                Tujuan Peminjaman
                <span class="text-danger">*</span>
            </label>

            <textarea name="tujuan"
            class="form-control"
            rows="3"><?= paparData($data['tujuan']) ?></textarea>

            <?php if (isset($errors['tujuan'])) { ?>
                <div class="text-danger">
                    <?= $errors['tujuan'] ?>
                </div>
            <?php } ?>

        </div>

        <div class="mb-3">

            <label class="form-label">
                Tarikh Peminjaman
                <span class="text-danger">*</span>
            </label>

            <input type="text"
            name="tarikh"
            class="form-control"
            placeholder="YYYY-MM-DD"
            value="<?= paparData($data['tarikh']) ?>">

            <?php if (isset($errors['tarikh'])) { ?>
                <div class="text-danger">
                    <?= $errors['tarikh'] ?>
                </div>
            <?php } ?>

        </div>

        <div class="mb-3">

            <label class="form-label">
                Tempoh Peminjaman
                <span class="text-danger">*</span>
            </label>

            <input type="text"
            name="tempoh"
            class="form-control"
            placeholder="Contoh: 3 hari"
            value="<?= paparData($data['tempoh']) ?>">

            <?php if (isset($errors['tempoh'])) { ?>
                <div class="text-danger">
                    <?= $errors['tempoh'] ?>
                </div>
            <?php } ?>

        </div>

        <div class="d-grid mb-4">

            <button type="submit" class="btn btn-primary">
                Submit
            </button>

        </div>

    </form>

</div>

</body>
</html>


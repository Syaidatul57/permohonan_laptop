
<?php

session_start();

// Sambungan database
$conn = new mysqli("localhost", "root", "", "db_permohonan");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// Ambil data daripada borang
$nama = trim($_POST['nama'] ?? '');
$no_ic = trim($_POST['no_ic'] ?? '');
$email = trim($_POST['email'] ?? '');
$tujuan = trim($_POST['tujuan'] ?? '');
$tarikh = trim($_POST['tarikh'] ?? '');
$tempoh = trim($_POST['tempoh'] ?? '');

// Kumpulkan data
$data = [
    'nama' => $nama,
    'no_ic' => $no_ic,
    'email' => $email,
    'tujuan' => $tujuan,
    'tarikh' => $tarikh,
    'tempoh' => $tempoh
];

// Validasi PHP
$errors = [];

// Nama
if ($nama == '') {
    $errors['nama'] = "Sila isi nama penuh.";
}

// IC
if ($no_ic == '') {
    $errors['no_ic'] = "Sila isi nombor kad pengenalan.";
} elseif (!ctype_digit($no_ic)) {
    $errors['no_ic'] = "Nombor kad pengenalan mestilah angka semata-mata.";
} elseif (strlen($no_ic) != 12) {
    $errors['no_ic'] = "Nombor kad pengenalan mestilah 12 digit.";
}

// Email
if ($email == '') {
    $errors['email'] = "Sila isi alamat e-mel.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = "E-mel anda tidak lengkap atau tidak sah.";
}

// Tujuan
if ($tujuan == '') {
    $errors['tujuan'] = "Sila nyatakan tujuan peminjaman.";
}

// Tarikh
$date = DateTime::createFromFormat('!Y-m-d', $tarikh);

if ($tarikh == '') {
    $errors['tarikh'] = "Sila isi tarikh peminjaman.";
} elseif (!$date || $date->format('Y-m-d') !== $tarikh) {
    $errors['tarikh'] = "Sila masukkan tarikh yang sah dalam format YYYY-MM-DD.";
}

// Tempoh
if ($tempoh == '') {
    $errors['tempoh'] = "Sila isi tempoh peminjaman.";
}

// Jika terdapat kesalahan
if (!empty($errors)) {

    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $data;

    header("Location: index.php");
    exit();

}

// 1. Simpan dalam Session
$_SESSION['permohonan'] = $data;

// 2. Simpan dalam Cookies
setcookie(
    'permohonan',
    json_encode($data),
    time() + 120,
    '/'
);

// 3. Simpan dalam MySQL
$check = $conn->query(
    "SELECT id FROM permohonan WHERE id = 1"
);

if ($check->num_rows == 0) {

    // INSERT kali pertama
    $stmt = $conn->prepare(
        "INSERT INTO permohonan
        (id, nama, no_ic, email, tujuan, tarikh, tempoh)
        VALUES (1, ?, ?, ?, ?, ?, ?)"
    );

} else {

    // UPDATE jika rekod sudah wujud
    $stmt = $conn->prepare(
        "UPDATE permohonan
        SET nama = ?,
            no_ic = ?,
            email = ?,
            tujuan = ?,
            tarikh = ?,
            tempoh = ?
        WHERE id = 1"
    );

}

// Masukkan parameter
$stmt->bind_param(
    "ssssss",
    $nama,
    $no_ic,
    $email,
    $tujuan,
    $tarikh,
    $tempoh
);

$stmt->execute();

$stmt->close();
$conn->close();

// Kembali ke index.php
header("Location: index.php?papar=session&berjaya=1");
exit();

?>


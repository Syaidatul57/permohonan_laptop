
<?php
session_start();

$conn = new mysqli("localhost", "root", "", "db_permohonan");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// Data kosong secara default
$data = [
    'nama' => '',
    'no_ic' => '',
    'email' => '',
    'tujuan' => '',
    'tarikh' => '',
    'tempoh' => ''
];

// Pilih sumber data
$papar = $_GET['papar'] ?? '';

if ($papar == 'session') {

    if (isset($_SESSION['permohonan'])) {
        $data = $_SESSION['permohonan'];
    }

} elseif ($papar == 'cookies') {

    if (isset($_COOKIE['permohonan'])) {
        $cookieData = json_decode($_COOKIE['permohonan'], true);

        if (is_array($cookieData)) {
            $data = array_merge($data, $cookieData);
        }
    }

} elseif ($papar == 'mysql') {

    $result = $conn->query("SELECT * FROM permohonan WHERE id = 1");

    if ($result && $result->num_rows > 0) {
        $data = array_merge($data, $result->fetch_assoc());
    }

} elseif (isset($_SESSION['old'])) {

    $data = array_merge($data, $_SESSION['old']);

}

// Ambil mesej error
$errors = $_SESSION['errors'] ?? [];
$berjaya = $_GET['berjaya'] ?? '';

unset($_SESSION['old']);
unset($_SESSION['errors']);

function paparData($value) {
    return htmlspecialchars(
        $value ?? '',
        ENT_QUOTES,
        'UTF-8'
    );
}

// Panggil fail paparan
require 'borang.view.php';


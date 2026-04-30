<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama      = trim(mysqli_real_escape_string($koneksi, $_POST['nama']));
    $email     = trim(mysqli_real_escape_string($koneksi, $_POST['email']));
    $tgl_lahir = $_POST['tgl'];
    $pesan     = trim(mysqli_real_escape_string($koneksi, $_POST['pesan']));

    $errors = [];

    if (strlen($nama) < 3) {
        $errors[] = "Nama minimal 3 huruf.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid.";
    }

    if (empty($tgl_lahir)) {
        $errors[] = "Tanggal lahir harus diisi.";
    }

    if (!empty($errors)) {
        $pesan_error = implode("<br>", $errors);
        header("Location: page2.html?status=error&msg=" . urlencode($pesan_error));
        exit();
    }

    $sql = "INSERT INTO pesan (nama, email, tgl_lahir, pesan)
            VALUES ('$nama', '$email', '$tgl_lahir', '$pesan')";

    if (mysqli_query($koneksi, $sql)) {
        header("Location: page2.html?status=sukses");
    } else {
        header("Location: page2.html?status=error&msg=" . urlencode("Gagal menyimpan: " . mysqli_error($koneksi)));
    }

} else {
    header("Location: index.html");
}

mysqli_close($koneksi);
exit();
?>

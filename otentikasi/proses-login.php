<?php
session_start();

require "../config.php";

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Ambil user berdasarkan username (prepared statement, aman dari SQL injection)
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM tabel_user WHERE username = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    // Password disimpan dalam bentuk hash (password_hash), dicek dengan password_verify
    if ($row && password_verify($password, $row['password'])) {
        session_regenerate_id(true);
        $_SESSION['nama']  = $row['fullname'];
        $_SESSION['level'] = $row['jabatan'];

        header("location: ../asset/template/dashboard.php");
        exit();
    }

    echo "<script>
            alert('Login gagal, username atau password salah');
            document.location.href = 'index_otentikasi.php';
          </script>";
}

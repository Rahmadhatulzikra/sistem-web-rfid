<?php
session_start();
include '../inc/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if (!$result) {
        die("Query Error: " . mysqli_error($conn));
    }

    $data = mysqli_fetch_assoc($result);

    if (mysqli_num_rows($result) > 0) {
        $_SESSION["username"] = $data["username"];
        $_SESSION["role"] = $data["role"];

        if ($data['role'] == 'admin' || $data['role'] == 'pengguna') {
            header("Location: home.php");
            exit;
        } else {
            echo "<script>
                alert('Peran tidak dikenali!');
                window.location.href='index.php';
            </script>";
        }

    } else {
        echo "<script>
            alert('Data tidak valid! Silakan periksa kembali username dan password Anda.');
            window.location.href = 'index.php';
        </script>";
    }

} else {
    echo "<script>
        alert('Akses langsung tidak diizinkan.');
        window.location.href = 'index.php';
    </script>";
}
?>
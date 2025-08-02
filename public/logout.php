<?php
session_start();
include '../inc/koneksi.php';

if (session_destroy()) {
    header("Location: index.php");
    exit;
}
?>
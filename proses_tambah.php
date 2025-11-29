<?php
include "koneksi.php";
require "functions.php";

if (isset($_POST['simpan'])) {

    $gambar = upload(); 
    $caption = $_POST['caption'];
    $lokasi = $_POST['lokasi'];
    
    $sql = "INSERT INTO post (gambar,caption,lokasi) VALUES ('$gambar','$caption','$lokasi')";
    $query = mysqli_query($koneksi, $sql);

    if ($query) {
        echo
    "<script> alert('berhasil tambah')
    window.location='index.php';
    </script>";
    } else {
        echo
        "<script> alert('gagal tambah')
        window.location='index.php';
        </script>";
    }
}
?>
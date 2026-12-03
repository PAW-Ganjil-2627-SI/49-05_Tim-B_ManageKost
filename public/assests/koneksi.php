<?php 
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db = "studi_kasus_7"
    $koneksi = mysqli_connect("localhost", "root", "", "studi_kasus_7");

    if (!$koneksi){
        die("Koneksi gagal: " . mysqli_connect_error());
    } else {
        echo "Koneksi ke data berhasil";
    }
?>
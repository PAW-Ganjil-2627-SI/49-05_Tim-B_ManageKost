<?php
    require "koneksi.php";
    if ($_SERVER["REQUEST METHOD"] == "POST"){
        $Barang = $_POST['Barang'];
        $Merek = $_POST['Merek'];
        $Kondisi = $_POST['Kondisi'];
        $sql = "INSERT INTO pengelolaan_master_inventaris (Barang, Merek, Kondisi)
                VALUES (?, ?, ?)";
        mysqli_execute_query($koneksi, $sql,
        [$Barang, $Merek, $Kondisi]);
        header("Location: index.php");
        exit;
    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="styleII.css">

</head>
<body>
    <h2>Pengelolaan Inventaris</h2>
    <form method="post" action="file:///C:/xampp/htdocs/wadpekan2/index.html">
        <label for="name">Barang:</label>
        <input type="text" name="Barang">
        <label for="name">Merk:</label>
        <input type="text" name="Merek">
        <label for="name">Kondisi</label>
        <input type="text" name="Kondisi">
        <button type ="submit">Lanjut</button>
    </form>
</body>
</html>
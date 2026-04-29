<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="POST">
        Nama: <br>
        <input type="text" name="nama"> <br>
        Usia: <br>
        <input type="text" name="usia"> <br>
        Jurusan: <br>
        <input type="text" name="jurusan"> <br>   
        Alamat: <br>
        <input type="text" name="alamat">
        <button type="submit">Submit</button>

    <?php
    echo "<br>";
   $nama = $_POST['nama'];
   $usia = $_POST['usia'];
   $jurusan = $_POST['jurusan'];
   $alamat = $_POST['alamat'];
   echo "Nama: " . $nama . "<br>";
   echo "Usia: " . $usia . "<br>";
   echo "jurusan: " . $jurusan . "<br>";
   echo "alamat: " . $alamat . "<br>";
   ?>
</body>
</html>
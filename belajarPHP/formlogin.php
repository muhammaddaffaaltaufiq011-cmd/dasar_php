<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="POST">
        Username: <br>
        <input type="text" name="Username"> <br>
        Password: <br>
        <input type="text" name="Password">
       <input type="submit" name="submit" value="submit">
<?php 
echo "<br>";
$nama = $_POST['Username'];
$password = $_POST['Password'];

echo "username: " . $nama;
echo "<br>";
echo "password: " . $password;
?>
</body>
</html>
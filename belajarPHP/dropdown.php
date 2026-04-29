<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    function hari ($namahari){
        $hari = array("Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu");
        echo "<select name='namahari'>";
        for ($i = 0; $i < count($hari); $i++){
            echo "<option value='$hari[$i]'>$hari[$i]</option>";
        }
        echo "</select>";
    }
    
    echo "Hari Lahir Anda: ";
    hari("hari lahir");
    ?> 
 
</body>
</html>
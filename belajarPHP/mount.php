<?php
    function hari ($namabulan){
        $bulan = array("Januari", "Februari", "Maret", "April", "Mei", "Juni", "July",
         "Agustus", "September", "Novembner", "Desember");
        echo "<select name='namabulan'>";
        for ($i = 0; $i < count($bulan); $i++){
            echo "<option value='$bulan[$i]'>$bulan[$i]</option>";
        }
        echo "</select>";
    }
    
    echo "Bulan Lahir Anda: ";
    hari("Bulan lahir");
    ?>

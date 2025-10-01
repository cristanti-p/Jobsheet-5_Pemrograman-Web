

<!DOCTYPE html>
<html>
    <head></head>
    <body>
        <h2>Array Terindeks dengan For Loop</h2>
        <?php
            $Listdosen = ["ELok Nur Hamdana", "Unggul Pamenang", "Bagus Nugraha"];
            $jumlah = count($Listdosen);

            for ($i = 0; $i < $jumlah; $i++) {
                echo $Listdosen[$i] . "<br>";
            }
        ?>
    </body>
</html>

<?php
//$pesan = "Saya anak wikrama";
//echo strrev($pesan);
?>

<?php
$kalimat = "Saya anak wikrama";
$pecah = explode(" ", $kalimat);
$balik = array_reverse($pecah);
echo implode(" ", $balik);
?>

<?php
// Membuat fungsi dengan parameter
function perkenalan($nama, $salam="Assalamualaikum"){
    echo $salam. ", ";
    echo "Perkenalkan, nama saya " . $nama . "<br/>";
    echo "Senang berkenalan dengan Anda<br/>";
}

// Memanggil fungsi dengan nilai langsung
perkenalan("Cristanti", "Hallo");

// Baris baru
echo "<hr>";

// Memanggil fungsi dengan variabel
$saya = "Revalina";
$sapaanSalam = "Selamat pagi!";

perkenalan($saya,);
?>

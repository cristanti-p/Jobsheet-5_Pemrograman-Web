<?php
$item = "Lorem ipsum dolor sit amet consectetur adipiscing elit, 
sed do eiusmod tempor incididunt ut labore et dolore magna aliqua";

echo "Panjang karakter : ".strlen($item)."<br>";
echo "Panjang kata : ".str_word_count($item)."<br>";
echo "Dibalik : ".strrev($item)."<br>";
echo "Cari ipsum : ".strpos($item,"ipsum")."<br>";
echo "Ubah ipsum jadi istimewa : ".str_replace("ipsum","istimewa",$item);
?>

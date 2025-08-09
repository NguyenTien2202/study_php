<?php 
$f = fopen('data/users', 'a');
$noidung = "test\n";
fwrite($f, $noidung);
fclose($f);
?>
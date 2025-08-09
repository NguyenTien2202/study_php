<?php 
$f = fopen('data/users', 'r');
//echo $f;
while(!feof($f)){
    $s = fgets($f);
    $mang2 = explode('|',$s);
    if(count($mang2) == 7){
        $mang[$mang2[1]] = [
            'avt'=>$mang2[0],
            'username'=>$mang2[1],
            'password'=>$mang2[2],
            'name'=>$mang2[3],
            'gender'=>$mang2[4],
            'phome'=>$mang2[5],
            'email'=>trim($mang2[6]),
        ];
    }
}
fclose($f);
?>
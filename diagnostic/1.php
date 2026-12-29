<?php
$prix = [8000, 5000, 15000, 3000, 12000];
$sepireir = 0;
$total = 0;
foreach ($prix as $p){
    if($p > 7000){
        $sepireir++;
    }
    $total = $total + $p ;
}
echo "Nombre de prix > 7000 : ";
echo $sepireir;
echo ",     Total : ";
echo $total;
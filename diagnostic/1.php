<?php
$arr = [8000, 5000, 15000, 3000, 12000];
$sum = 0;
$count = 0;
for($i = 0; $i<count($arr); $i++){
    $sum += $arr[$i];
    if($arr[$i] > 7000){
        $count++ ;
    } 
}
echo $sum . '<br>' . $count;
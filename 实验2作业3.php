<?php
function my_sort($arr){
    $len = count($arr);
    for($i=0; $i<$len-1; $i++){
        for($j=0; $j<$len-1-$i; $j++){
            if($arr[$j] > $arr[$j+1]){
                $temp = $arr[$j];
                $arr[$j] = $arr[$j+1];
                $arr[$j+1] = $temp;
            }
        }
    }
    return $arr;
}
$arr = array(34, 12, 5, 67, 23, 89, 1);
$sort_arr=my_sort($arr);
foreach($sort_arr as $value){
    echo $value." ";
}
?>

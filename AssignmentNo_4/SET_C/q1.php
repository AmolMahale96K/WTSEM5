<?php
    $keys = $_REQUEST['keys'];
    $values = $_REQUEST['values'];
    $op = $_REQUEST['op'];

    $k = explode(':',$keys); 
    $v = explode(':',$values);

    $arr = array();
    for($i=0;$i<count($k);$i++){
        $arr[$k[$i]] = $v[$i];
    }

    switch($op){
        case 1:
            asort($arr);
            print_r($arr);
            break;
        case 2:
            ksort($arr);
            print_r($arr);
            break;
        case 3:
            arsort($arr);
            print_r($arr);
            break;
        case 4:
            krsort($arr);
            print_r($arr);
            break;
    }
?>
<?php
$str = $_REQUEST['str'];
$sep = $_REQUEST['sep'];
$op = $_REQUEST['op'];

switch ($op) 
{  
    case 1: $a = explode($sep, $str);
            foreach ($a as $t)
                echo $t . "<br>";
            break;
    case 2: $b = str_replace($sep, '?', $str);
            echo $b;
            break;
    case 3: 
         echo strrchr($str, $sep);
            // $a = explode($sep, $str);
            // $index = count($a) - 1;
            // echo $a[$index];
            // break;
}
?>
<?php
    $str1 = $_REQUEST['str1'];
    $str2 = $_REQUEST['str2'];
    $pos = $_REQUEST['pos'];
    $no = $_REQUEST['no'];
    
    $op = $_REQUEST['op'];

    if($op == 1)
    {
        $temp = substr($str1,$pos,$no);
        // echo "<br>$temp";
        echo str_replace($temp,' ',$str1);
    } 
    else if($op ==2)
    {
        $temp = substr($str1,$pos);
        $str2 = $str2.' '.$temp;
        echo substr_replace($str1,$str2,$pos);
    }
    else if($op == 3)
    {
        echo substr_replace($str1,$str2,$pos,$no);
    }
    else if($op == 4)
    {
        echo substr_replace($str1,$str2,$pos);
    }
?>
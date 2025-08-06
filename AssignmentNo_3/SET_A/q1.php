<?php
    include "q11.php";
    $a = $_REQUEST['no1'];
    $b = $_REQUEST['no2'];
    $choice = $_REQUEST['op']; 

    switch($choice):
        case 1: if(!empty($a) && !empty($b))        
                    remainder($a,$b);
                else
                    remainder();    
                break;
        case 2: $ans = power($a,$b);
                echo "<br> $a raise to $b is $ans";
                break;
        case 3: sum($a);
                break;
        case 4: $ans = fact($b);
                echo "<br>Factorial of $b is $ans";
                break;
    endswitch;
?>
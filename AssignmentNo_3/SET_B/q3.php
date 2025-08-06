<?php
    $name = $_REQUEST['name'];
    $college = $_REQUEST['college'];
    $msg = $_REQUEST['msg'];

    function greeting($a="GUEST",$b="UNKNOWN",$c="HELLO"){
        echo "<br>$c $a<br>Your college name is $b";
    }
    if(!empty($name) && !empty($college) && !empty($msg))
        greeting($name,$college,$msg);
    else if(!empty($name) && !empty($college))
        greeting($name,$college); 
    else if(!empty($name))
        greeting($name); 
    else 
        greeting();    
?>
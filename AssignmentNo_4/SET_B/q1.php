<!-- Write a PHP script that inserts a new item in an array at any position.
(hint : use array_splice()) -->
<?php
    $arr = $_REQUEST['arr'];
    $val = $_REQUEST['val'];
    $pos = $_REQUEST['pos'];

    $array = explode(':',$arr);
    array_splice($array, $pos, 0, $val);  
    echo "After inserting $val in the array is : "; 
    foreach($array as $x)  
    { 
        echo "$x "; 
    } 
?>
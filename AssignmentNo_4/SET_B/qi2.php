<?php
    $IndArr = $_REQUEST['IndArr'];
    $SrInd = $_REQUEST['SrInd'];

    $arr = explode(':',$IndArr);

    print_r($arr); 
    echo "<br>";

    if(in_array($SrInd,$arr))
        echo "<br>$SrInd is present in Indexed Array";
    else
        echo "<br>$SrInd is not present in Indexed Array;";
?>
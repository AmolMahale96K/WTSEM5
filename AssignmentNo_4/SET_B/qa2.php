<?php
    $AssoArrKey = $_REQUEST['AssoArrKey'];
    $AssoArrVal = $_REQUEST['AssoArrVal'];
   
    $SrAssoKey = $_REQUEST['SrAssoKey'];
    $SrAssoVal = $_REQUEST['SrAssoVal'];

    $aakeys = explode(':',$AssoArrKey);
    $aavalues = explode(':',$AssoArrVal);

    $AssoArr = array();
    for($i=0;$i<count($aakeys);$i++){
        $AssoArr[$aakeys[$i]] = $aavalues[$i];
    }

    print_r($AssoArr);

    if(array_key_exists($SrAssoKey,$AssoArr))
        echo "<br> $SrAssoKey is present associative Array";
    else
        echo "<br> $SrAssoKey is not present in associative Array";
    
    if(array_key_exists($SrAssoVal,$AssoArr))
        echo "<br><br> $SrAssoVal value is present associative Array";
    else
        echo "<br><br> $SrAssoVal  value is not present in associative Array";
?>
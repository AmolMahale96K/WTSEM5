<?php
    $keys1 = $_REQUEST['keys1'];
    $values1 = $_REQUEST['values1'];
    $keys2 = $_REQUEST['keys2'];
    $values2 = $_REQUEST['values2'];
    $op = $_REQUEST['op'];

    $k1 = explode(':',$keys1); 
    $v1 = explode(':',$values1);
    $k2 = explode(':',$keys2); 
    $v2 = explode(':',$values2);

    $arr1 = array();
    for($i=0;$i<count($k1);$i++){
        $arr1[$k1[$i]] = $v1[$i];
    }
    $arr2 = array();
    for($i=0;$i<count($k2);$i++){
        $arr2[$k2[$i]] = $v2[$i];
    }
    function isOdd($x)
    {
        if($x % 2 != 0)
            return 1;
        else
            return 0;
    }
    switch($op)
    {
        case 1:
            $x = array_chunk($arr1,2,true);
            echo "New Array after dividing into 2 chunks :<br> ";
            print_r($x);
            break;
        case 2:
            asort($arr1);
            print_r($arr1);
            break;
        case 3:
            $ans = array_filter($arr1,'isOdd');
            echo "Array of odd elements: <br>";
            print_r($ans);
            break;
        case 4:
            $x = array_merge($arr1,$arr2);
            echo "Merge array : <br>";
            print_r($x);
            break;
        case 5:
            $x = array_intersect($arr1,$arr2);
            echo "Intersection of two arrays : <br>";
            print_r($x);
            break;
        case 6:
            $x = array_merge($arr1,$arr2);
            echo "Union of two arrays is : <br>";
            print_r($x);
            break;
            break;
        case 7:
            $x = array_diff_assoc($arr1,$arr2);
            echo "Set Difference of array is: <br>";
            print_r($x);
            break;
    }
?>
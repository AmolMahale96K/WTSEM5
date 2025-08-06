<?php
$str1 = $_REQUEST['str1'];
$str2 = $_REQUEST['str2'];
$op = $_REQUEST['op'];
$n = $_REQUEST['n'];

if (strlen($str1) > strlen($str2)) {
    $big = $str1;
    $small = $str2;
} 
else 
{
    $big = $str2;
    $small = $str1;
}
if ($op == 1) 
{
    if (strpos($big, $small) == 0)
        echo "<br> \"$small\" appears at the start of \"$bid\" ";
    else
        echo "<br> \"$small\" doesn't appear at the start of \"$big\" ";
} 
else if ($op == 2) 
{
    $ans = strpos($str1, $str2);
    echo "<br>PHP String is found at $ans index position";
} 
else if ($op == 3) 
{
    $ans = strncasecmp($str1, $str2, $n);
    // echo "<br>$ans";
    if ($ans == 0)
        echo "<br> \"$str2\" substring is present in \"$str1\" ";    
    else
        echo "<br> \"$str2\" substring is not present in \"$str1\" ";       
}
?>
<!-- // $a = explode(' ',$big);
        // foreach($a as $t)
        //     echo "<br>".$t; -->
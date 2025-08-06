<?php
    function remainder($x=1,$y=1)
    {
        echo "<br> $x mod $y = ".($x%$y);
    }
    function power($x,$n)
    {
        $ans = 1;
        for($i=1;$i<=$n;$i++)
            $ans = $ans * $x; 
        return $ans;
    }
    function sum($n)
    {
        $ans = 0;
        for($i=1;$i<=$n;$i++)
            $ans = $ans + $i;
        echo "<br>Sum of first $n numbers is $ans";
    }
    function fact($n)
    {
        $ans = 1;
        for($i=1;$i<=$n;$i++)
            $ans = $ans * $i;
        return $ans;
    }
?>
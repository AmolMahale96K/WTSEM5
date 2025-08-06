<?php
    //Create an array of 30 Fahrenheit high temperatures for a spring month.
    $temp = array(
        68, 70, 72, 58, 60, 79, 82, 73, 75, 77, 73, 58, 63, 79, 78,
        68, 72, 73, 80, 79, 68, 72, 75, 77, 73, 78, 82, 85, 89, 83
    );
    $op = $_REQUEST['op'];
    //Get number of temps.
    $count = count($temp);
    //Get a total of all temps.
    $total = 0;
    foreach ($temp as $h) { 
        $total += $h;
    }
    //Calculate average.
    $avg = round($total / $count);

    if($op == 1){
        //Send data to the browser. &amp;deg; is the ASCII code for the degree sign.
        echo "<p>The average high temperature for the month was $avg &deg;F.</p>\n";
    }
    else if($op == 2){
        //Sort the temps and get the top and bottom five. 
        //Use rsort to produce a descending sort.
        rsort($temp);
        //Pull out the top 5 temps.
        $topTemps = array_slice($temp, 0, 5);
        echo "<p>The warmest five high temperatures were: <br />\n";
        foreach ($topTemps as $t) {
            echo "$t &deg;F <br> \n";
        }
    }
    else if($op == 3){
        //Pull out the bottom five temps.
        $lowTemps = array_slice($temp, -5, 5);
        echo "<p>The coolest five high temperatures were: <br/>\n";
        foreach ($lowTemps as $l) {
            echo "$l &deg;F <br> \n";
        }
    }
   
?>
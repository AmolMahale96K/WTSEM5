<?php
    $file = $_REQUEST['fname'];
    if(file_exists($file)){
        $fp = fopen($file,"r");
        echo "<table border = 2>";
        echo "<tr>";
            echo "<th>ITEM_CODE</th>";
            echo "<th>ITEM_NAME</th>";
            echo "<th>UNIT_SOLD</th>";
            echo "<th>RATE</th>";
        echo "</tr>"; 
        while(!feof($fp)){
            $line = fgets($fp);
            $data = explode(" ",$line);
             
            // $lw = array_pop($data);
            // $total = 722;
            // $total = 0;
            // $total = data[3];
            echo "<tr>";
                echo "<td>".$data[0]."</td>";
                echo "<td>".$data[1]."</td>";
                echo "<td>".$data[2]."</td>";
                echo "<td>".$data[3]."</td>";
            echo "</tr>";  
        }
        // echo "<tr>";
        //     echo "<th colspan=3>Total</th>"; 
        //     echo "<td>".$total."</td>";
        // echo "</tr>";

        
        // while(!feof($fp)){
        //     $line = fgets($fp);
        //     $data = explode(" ",$line);
        //     $total = $data[3] + $data[3];
         
        //     echo "<td colspan=3>".$total."</td>";
        // echo "</tr>";
        // }

        echo "</table>";
        fclose($fp);
    }else{
        echo "<br>$file doen't exists";
    }
?>
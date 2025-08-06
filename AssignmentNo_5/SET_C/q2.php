<?php
    $con = pg_connect("host=localhost user=postgres password=sql123 dbname=prop_owner");
    if($con){
        $oname = $_REQUEST['oname'];
        $o = pg_query("select * from owner");
        $p = pg_query("select * from property");
        echo "Original tables are: ";
        echo "<br>Owner table:";
        echo "<table border = 2 >";
            echo "<tr>";
                echo "<td>ONAME</td>";
                echo "<td>ADDRESS</td>";
                echo "<td>PHONENO</td>";
            echo "</tr>"; 
            while ($row = pg_fetch_array($o)) {
                echo "<tr>";
                    echo "<td>".$row['oname']."</td>";
                    echo "<td>".$row['address']."</td>";
                    echo "<td>".$row['phoneno']."</td>";
                echo "</tr>";
            }
        echo "</table>";
        echo "<br>Property table:";
        echo "<table border = 2 >";
            echo "<tr>";
                echo "<td>ONAME</td>";
                echo "<td>PNO </td>";
                echo "<td>DESCRIPTION</td>";
                echo "<td>AREA(in sq feet)</td>";
            echo "</tr>";
            while ($row = pg_fetch_array($p)) {
                echo "<tr>";
                    echo "<td>".$row['oname']."</td>";
                    echo "<td>".$row['pno']."</td>";
                    echo "<td>".$row['description']."</td>";
                    echo "<td>".$row['area']."</td>";
                echo "</tr>";
            }
        echo "</table>";
        echo "<br>Result is: ";
        $result = pg_query("select owner.oname,address,pno,description,area from owner,property where owner.oname = property.oname and owner.oname='$oname'");
        echo "<table border = 2 >";
            echo "<tr>";
                echo "<td>ONAME</td>";
                echo "<td>ADDRESS</td>";
                echo "<td>PNO</td>";
                echo "<td>DESC</td>";
                echo "<td>AREA</td>";
            echo "</tr>";
            while ($row = pg_fetch_array($result)) {
                echo "<tr>";
                    echo "<td>".$row['oname']."</td>";
                    echo "<td>".$row['address']."</td>";
                    echo "<td>".$row['pno']."</td>";
                    echo "<td>".$row['description']."</td>";
                    echo "<td>".$row['area']."</td>";
                echo "</tr>";
            }
        echo "</table>";
    }else{
        echo "<br>Database is NOT connected";
    }
    

?>
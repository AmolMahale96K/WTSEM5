<?php
    $con = pg_connect("host=localhost user=postgres password=sql123 dbname=stud_comp");
    if($con){
        $tcname = $_REQUEST['tcname'];
        $s = pg_query("select * from student");
        $c = pg_query("select * from competition");
        $sc = pg_query("select * from stud_comp");
        echo "<br>original tables are:";
        echo "<br>Student table";
        echo "<table border = 2 >";
                echo "<tr>";
                    echo "<td>SID</td>";
                    echo "<td>SNAME</td>";
                    echo "<td>CLASS</td>";
                echo "</tr>";
                while ($row = pg_fetch_array($s)) {
                echo "<tr>";
                    echo "<td>".$row['sid']."</td>";
                    echo "<td>".$row['sname']."</td>";
                    echo "<td>".$row['sclass']."</td>";
                echo "</tr>";
                }
        echo "</table>";
        echo "<br>competition table";
        echo "<table border = 2 >";
                echo "<tr>";
                    echo "<td>CID</td>";
                    echo "<td>CNAME</td>";
                    echo "<td>CTYPE</td>";
                echo "</tr>";
                while ($row = pg_fetch_array($c)) {
                echo "<tr>";
                    echo "<td>".$row['cid']."</td>";
                    echo "<td>".$row['cname']."</td>";
                    echo "<td>".$row['ctype']."</td>";
                echo "</tr>";
                }
        echo "</table>";
        echo "<br>stud_comp table: ";
        echo "<table border = 2 >";
                echo "<tr>";
                    echo "<td>SID</td>";
                    echo "<td>CID</td>";
                    echo "<td>RANK</td>";
                    echo "<td>YEAR</td>";
                echo "</tr>";
                while ($row = pg_fetch_array($sc)) {
                echo "<tr>";
                    echo "<td>".$row['sid']."</td>";
                    echo "<td>".$row['cid']."</td>";
                    echo "<td>".$row['rank']."</td>";
                    echo "<td>".$row['year']."</td>";
                echo "</tr>";
                }
        echo "</table>";

        echo "<br>Result table: ";
        $result = pg_query("select student.sid,sname,sclass,cname,rank from student,competition,stud_comp where cname = '$tcname' and rank =1 and student.sid = stud_comp.sid and competition.cid = stud_comp.cid");

        echo "<table border = 2 >";
                echo "<tr>"; 
                    echo "<td>SID</td>";
                    echo "<td>SNAME</td>";
                    echo "<td>CLASS</td>";
                    echo "<td>CNAME</td>";
                    echo "<td>RANK</td>";
                echo "</tr>";
                while ($row = pg_fetch_array($result)) {
                echo "<tr>";
                    echo "<td>".$row['sid']."</td>";
                    echo "<td>".$row['sname']."</td>";
                    echo "<td>".$row['sclass']."</td>";
                    echo "<td>".$row['cname']."</td>";
                    echo "<td>".$row['rank']."</td>";
                echo "</tr>";
                }
        echo "</table>";
    }else{
        echo "<br>Database is NOT connected";
    }
    
?> 
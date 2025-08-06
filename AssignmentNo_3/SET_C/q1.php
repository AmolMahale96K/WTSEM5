<?php
$code = $_REQUEST['code'];
$subject = $_REQUEST['subject'];
$mks = $_REQUEST['mks'];
$AllSerialNumbers = explode(":", $code);
$AllSubjectNames = explode(":", $subject);
$AllSubjectMarks = explode(":", $mks);
?>
<table border="1">
    <tr>
        <td>SERIAL NUMBER</td>
        <td>SUBJECT NAME</td>
        <td>SUBJECT MARKS</td> 
    </tr>
    <?php
    $sum = 0; 
    for ($i = 0; $i < count($AllSerialNumbers); $i++) {
        echo "<tr>";
        echo "<td >" . $AllSerialNumbers[$i] . "</td>";
        echo "<td>" . $AllSubjectNames[$i] . "</td>";
        echo "<td>" . $AllSubjectMarks[$i] . "</td>";
        $sum = $sum + $AllSubjectMarks[$i];
        echo "</tr>";
    }
    ?>
    <tr>
        <td colspan=2>TOTAL</td>
        <td><?= $sum ?></td>
    </tr>
    <tr>
        <td colspan="2">PERCENTAGE</td>
        <?php
        $per = $sum / 5;
        ?>
        <td><?= $per ?></td>
    </tr>
    <?php
        if ($per >= 80)
            $grade = 'O';
        else if ($per >= 70 && $per < 80)
            $grade = "A";
        else if ($per >= 60 && $per < 70)
            $grade = "B";
        else if ($per >= 50 && $per < 60)
            $grade = "C";
        else if ($per >= 40 && $per < 50)
            $grade = "PASS";
        else
            $grade = "FAIL";
    ?>
    <tr>
        <td colspan=2>GRADE</td>
        <td><?= $grade ?></td>
    </tr>
</table>
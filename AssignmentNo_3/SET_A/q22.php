<?php
function operation($str, $op) 
{
    switch ($op) {
        case 1:
            echo "<br>Length of $str is :" . strlen($str);
            break;
        case 2: 
            $cnt = 0;
            for ($i = 0; $i < strlen($str); $i++) {
                if ($str[$i] == 'a' || $str[$i] == 'e' || $str[$i] == 'i' || $str[$i] == 'o' || $str[$i] == 'u' || $str[$i] == 'A' || $str[$i] == 'E' || $str[$i] == 'I' || $str[$i] == 'O' || $str[$i] == 'U')
                    $cnt++;
            }
            echo "<br> Number of Vowels is $cnt";
            break;
        case 3:
            $str1 = strtolower($str);
            echo "LowerCase: " . $str1;

            $str2 = ucwords($str1);
            echo "<br>TitleCase: " . $str2;
            break;
        case 4:
            echo str_pad($str, 50, "*", STR_PAD_BOTH);
            break;
        case 5:
            $s = ltrim($str);
            echo "<br>'$str' is having length as ".strlen($str);
            echo "<br>By removing whitespaces String is '$s' with length as ".strlen($s);
            break;
        case 6:
            echo "<br>Reverse of $str is: " . strrev($str);
            break;
    }
}

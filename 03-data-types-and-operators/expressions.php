<?php
echo 2 + 3 * 4, "\n";
echo (2 + 3) * 4, "\n";
echo 20 - 8 - 2, "\n";
echo 2 ** 3 ** 2, "\n";

$x = $y = 7;                  // assignment is an expression too
echo $x + $y, "\n";

$marks = 68;
$grade = match (true) {
    $marks >= 75 => "Distinction",
    $marks >= 40 => "Pass",
    default      => "Fail",
};
echo $grade, "\n";

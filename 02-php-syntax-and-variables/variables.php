<?php
$name  = "Asha";
$marks = 82;

echo "Name: $name\n";          // double quotes read variables
echo 'Name: $name', "\n";      // single quotes do not
echo "Marks: " . $marks . "\n";

$marks = 90;                   // a variable can change
echo "New marks: {$marks}\n";

function counter()
{
    static $count = 0;         // keeps its value between calls
    $count++;
    echo "Call number $count\n";
}
counter();
counter();

$college = "City College";
function showCollege()
{
    global $college;           // reach the outer variable
    echo $college, "\n";
}
showCollege();

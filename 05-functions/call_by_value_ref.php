<?php
// Call by value: receives a copy; original variable is unchanged
function addTenByValue($num)
{
    $num += 10;
    echo "Inside addTenByValue: $num\n";
}

$x = 5;
addTenByValue($x);
echo "After call by value, \$x = $x\n";

// Call by reference (&): modifies the original variable directly
function addTenByReference(&$num)
{
    $num += 10;
    echo "Inside addTenByReference: $num\n";
}

$y = 5;
addTenByReference($y);
echo "After call by reference, \$y = $y\n";

// Practical example: swapping two variables
function swap(&$a, &$b)
{
    $temp = $a;
    $a = $b;
    $b = $temp;
}

$first = 10;
$second = 20;
swap($first, $second);
echo "Swapped: first = $first, second = $second\n";

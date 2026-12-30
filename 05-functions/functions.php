<?php
// Simple function without parameters
function greet()
{
    echo "Welcome to PHP Functions!\n";
}
greet();

// Function with parameters and default value
function greetStudent($name, $course = "PHP")
{
    echo "Hello $name, enrolled in $course.\n";
}
greetStudent("Asha");
greetStudent("Ravi", "Web Dev");

// Function with return value and type declarations
function addNumbers(int $a, int $b): int
{
    return $a + $b;
}
$sum = addNumbers(12, 8);
echo "Sum: $sum\n";

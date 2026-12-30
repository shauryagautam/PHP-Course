<?php
// Recursive function: factorial of n (n!)
function factorial(int $n): int
{
    if ($n <= 1) {
        return 1; // base case stops recursion
    }
    return $n * factorial($n - 1);
}

echo "Factorial of 5: ", factorial(5), "\n";

// Recursive countdown
function countdown(int $n): void
{
    if ($n <= 0) {
        echo "Done!\n";
        return;
    }
    echo $n, " ";
    countdown($n - 1);
}

countdown(5);

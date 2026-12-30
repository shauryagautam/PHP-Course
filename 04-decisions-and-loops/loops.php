<?php
// 1. while loop
echo "while: ";
$i = 1;
while ($i <= 5) {
    echo $i, " ";
    $i++;
}
echo "\n";

// 2. do...while loop (runs at least once)
echo "do-while: ";
$j = 10;
do {
    echo $j, " ";
    $j++;
} while ($j <= 5);
echo "\n";

// 3. for loop
echo "for: ";
for ($k = 2; $k <= 10; $k += 2) {
    echo $k, " ";
}
echo "\n";

// 4. foreach loop
$subjects = ["PHP", "DBMS", "OS"];
foreach ($subjects as $index => $subject) {
    echo "$index: $subject\n";
}

// 5. break and continue
echo "break & continue: ";
for ($n = 1; $n <= 10; $n++) {
    if ($n % 2 == 0) {
        continue; // skip even numbers
    }
    if ($n > 7) {
        break;    // stop loop after 7
    }
    echo $n, " ";
}
echo "\n";

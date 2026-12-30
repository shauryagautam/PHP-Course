<?php
$a = 17;
$b = 5;

echo "Arithmetic\n";
echo $a + $b, " ", $a - $b, " ", $a * $b, " ",
     $a / $b, " ", $a % $b, " ", $b ** 2, "\n";

echo "Assignment\n";
$t = 10;
$t += 5;  echo $t, " ";
$t -= 3;  echo $t, " ";
$t *= 2;  echo $t, " ";
$t /= 4;  echo $t, "\n";

echo "Comparison\n";
var_dump(10 == "10");
var_dump(10 === "10");
var_dump($a != $b);
var_dump($a > $b);
echo $a <=> $b, "\n";

echo "Increment\n";
$i = 5;
echo $i++, " ", $i, " ", ++$i, " ", $i--, " ", --$i, "\n";

echo "Logical\n";
var_dump($a > 10 && $b > 10);
var_dump($a > 10 || $b > 10);
var_dump(!($a > 10));
var_dump($a > 10 xor $b > 1);

echo "String\n";
$s = "Web";
$s .= " " . "Development";
echo $s, "\n";

echo "Ternary and ??\n";
echo $a % 2 == 0 ? "even" : "odd", "\n";
echo $_GET["user"] ?? "guest", "\n";

echo "Array union\n";
print_r([0 => "a", 1 => "b"] + [1 => "x", 2 => "c"]);

echo "Bitwise\n";
echo 6 & 3, " ", 6 | 3, " ", 6 ^ 3, " ",
     ~6, " ", 6 << 1, " ", 6 >> 1, "\n";

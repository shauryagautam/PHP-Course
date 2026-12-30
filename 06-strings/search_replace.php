<?php
$text = "PHP is easy and PHP is powerful.";

// Searching
$pos = strpos($text, "easy");
echo "Position of 'easy': $pos\n";

var_dump(str_contains($text, "powerful"));
var_dump(str_starts_with($text, "PHP"));
var_dump(str_ends_with($text, "powerful."));

// Replacing
$updated = str_replace("PHP", "Python", $text, $count);
echo "$updated (replaced $count times)\n";

// Case-insensitive replace
echo str_ireplace("php", "Java", "Learning PHP today"), "\n";

// Replace part of a string by position
echo substr_replace("Hello World", "PHP", 6, 5), "\n";

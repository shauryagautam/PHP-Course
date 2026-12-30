<?php
// Formatting strings
$name = "Asha";
$score = 89.456;

printf("Student: %s | Score: %.2f\n", $name, $score);
$formatted = sprintf("ID-%04d", 27);
echo "Formatted ID: $formatted\n";
echo "Price: ", number_format(123456.789, 2), "\n";

// Trimming whitespace
$raw = "   Hello PHP   ";
echo "Trimmed: '", trim($raw), "'\n";

// Common string library functions
$sentence = "learning php is fun";
echo "Length: ", strlen($sentence), "\n";
echo "Word count: ", str_word_count($sentence), "\n";
echo "Uppercase: ", strtoupper($sentence), "\n";
echo "Title case: ", ucwords($sentence), "\n";
echo "Substring: ", substr($sentence, 9, 3), "\n";
echo "Reversed: ", strrev("PHP"), "\n";

// Splitting and joining strings
$tags = "php,html,css";
$parts = explode(",", $tags);
print_r($parts);
echo "Joined: ", implode(" | ", $parts), "\n";

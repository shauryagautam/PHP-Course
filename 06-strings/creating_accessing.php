<?php
// Creating strings: single quotes, double quotes, and heredoc
$course = "PHP";
$single = 'Welcome to $course';
$double = "Welcome to $course";

echo $single, "\n";
echo $double, "\n";

$note = <<<TEXT
Course: $course
Level: Beginner
TEXT;
echo $note, "\n";

// Accessing individual characters by index (0-based)
$word = "Hello";
echo "First letter: ", $word[0], "\n";
echo "Last letter: ", $word[strlen($word) - 1], "\n";

// Updating a character at a specific index
$word[0] = "J";
echo "Modified: $word\n";

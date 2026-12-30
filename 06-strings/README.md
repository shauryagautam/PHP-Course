# 06 — Strings

This folder covers creating and accessing strings, searching and replacing text, formatting strings, and built-in PHP string library functions.

## How to Run

```bash
php 06-strings/creating_accessing.php
php 06-strings/search_replace.php
php 06-strings/formatting_and_library.php
```

---

## 1. Code Walkthrough: `creating_accessing.php`

```php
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
```

### Explanation

- **Single vs. Double quotes**: Single quotes print `$course` literally; double quotes replace `$course` with `"PHP"`.
- **Heredoc (`<<<TEXT ... TEXT;`)**: Lets you write multi-line strings cleanly while still interpolating variables like `$course`.
- **Character indexing (`$word[0]`)**: Strings are 0-indexed, so `$word[0]` is `'H'` and `$word[strlen($word) - 1]` is `'o'`. You can also overwrite a character by index (`$word[0] = "J"` turns `"Hello"` into `"Jello"`).

### Expected Output (`creating_accessing.php`)

```text
Welcome to $course
Welcome to PHP
Course: PHP
Level: Beginner
First letter: H
Last letter: o
Modified: Jello
```

---

## 2. Code Walkthrough: `search_replace.php`

```php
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
```

### Explanation

- **`strpos($text, "easy")`**: Returns the 0-based index where `"easy"` starts (`7`), or `false` if not found.
- **`str_contains`, `str_starts_with`, `str_ends_with` (PHP 8.0+)**: Return `true` or `false` for simple substring checks.
- **`str_replace` & `str_ireplace`**: Replace all occurrences of a substring (`str_ireplace` ignores uppercase/lowercase). The optional `$count` variable records how many replacements happened.
- **`substr_replace`**: Replaces `5` characters starting at index `6` (`"World"`) with `"PHP"`.

### Expected Output (`search_replace.php`)

```text
Position of 'easy': 7
bool(true)
bool(true)
bool(true)
Python is easy and Python is powerful. (replaced 2 times)
Learning Java today
Hello PHP
```

---

## 3. Code Walkthrough: `formatting_and_library.php`

```php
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
```

### Explanation

- **`printf` / `sprintf`**: Format values using placeholders (`%s` for string, `%.2f` for 2-decimal float, `%04d` for zero-padded 4-digit integer). `printf` prints immediately; `sprintf` returns the formatted string.
- **`number_format`**: Adds thousands separators and rounds decimals (`123,456.79`).
- **`trim`**: Removes leading and trailing spaces.
- **Library functions**: `strlen` (byte length), `str_word_count` (number of words), `strtoupper` / `ucwords` (casing), `substr` (extract slice), `strrev` (reverse), `explode` (string to array), and `implode` (array to string).

### Expected Output (`formatting_and_library.php`)

```text
Student: Asha | Score: 89.46
Formatted ID: ID-0027
Price: 123,456.79
Trimmed: 'Hello PHP'
Length: 19
Word count: 4
Uppercase: LEARNING PHP IS FUN
Title case: Learning Php Is Fun
Substring: php
Reversed: PHP
Array
(
    [0] => php
    [1] => html
    [2] => css
)
Joined: php | html | css
```

# 01 — Introduction to PHP

This folder introduces your first PHP script: how PHP code starts, how comments work, how to print output, and how case sensitivity behaves in PHP.

## How to Run

```bash
php 01-introduction-to-php/hello.php
```

---

## Code Walkthrough: `hello.php`

```php
<?php
// Single-line comment
# Also a single-line comment
/* A comment that
   spans lines */

echo "Hello, PHP!\n";
ECHO "Keywords ignore case\n";
print "print also works\n";

$city = "Delhi";
$City = "Pune";       // a different variable
echo "$city and $City\n";
```

### Line-by-Line Explanation

1. **`<?php`**
   - Tells PHP that everything below is PHP code.
   - Because this file contains only PHP (no HTML), we omit the closing `?>` tag to avoid accidental whitespace in the output.

2. **Comments (`//`, `#`, `/* ... */`)**
   - PHP completely ignores comments; they are notes for humans.
   - `//` and `#` comment out a single line.
   - `/* ... */` comments out multiple lines.

3. **Printing output (`echo` and `print`)**
   - `echo` prints text to the terminal (or browser). `\n` adds a new line in the terminal.
   - `ECHO` works the same as `echo` because **PHP keywords are not case-sensitive** (though lowercase `echo` is the standard style).
   - `print` also outputs text. Unlike `echo`, `print` only takes one value and returns `1`.

4. **Variable case sensitivity (`$city` vs `$City`)**
   - **Variable names are case-sensitive** in PHP.
   - `$city` (`"Delhi"`) and `$City` (`"Pune"`) are two separate variables.
   - Inside double quotes (`"$city and $City\n"`), PHP replaces each variable with its value.

### Expected Output

```text
Hello, PHP!
Keywords ignore case
print also works
Delhi and Pune
```

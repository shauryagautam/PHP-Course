# 02 — PHP Syntax, Variables, and Constants

This folder covers how to store values in **variables** (which can change) and **constants** (which stay fixed), along with quotes and variable scope.

## How to Run

```bash
php 02-php-syntax-and-variables/variables.php
php 02-php-syntax-and-variables/constants.php
```

---

## 1. Code Walkthrough: `variables.php`

```php
<?php
$name  = "Asha";
$marks = 82;

echo "Name: $name\n";          // double quotes read variables
echo 'Name: $name', "\n";      // single quotes do not
echo "Marks: " . $marks . "\n";

$marks = 90;                   // a variable can change
echo "New marks: {$marks}\n";

function counter()
{
    static $count = 0;         // keeps its value between calls
    $count++;
    echo "Call number $count\n";
}
counter();
counter();

$college = "City College";
function showCollege()
{
    global $college;           // reach the outer variable
    echo $college, "\n";
}
showCollege();
```

### Explanation

- **Creating and updating variables**: Variables always start with `$`. Assigning `$marks = 82;` creates it, and `$marks = 90;` replaces the old value.
- **Double quotes vs. Single quotes**:
  - `"Name: $name\n"` **evaluates** `$name` (prints `Name: Asha`) and `\n` (new line).
  - `'Name: $name'` prints the literal text `$name` without replacing the variable.
  - `{$marks}` uses curly braces to clearly separate the variable name inside a double-quoted string.
  - `.` joins (concatenates) strings together: `"Marks: " . $marks . "\n"`.
- **`static` scope (`counter()`)**: Normally a local variable inside a function resets every time the function runs. Adding `static` tells PHP to remember `$count` between calls, so calling `counter()` twice prints `1` then `2`.
- **`global` scope (`showCollege()`)**: Variables defined outside a function are not visible inside it by default. `global $college;` brings the outer `$college` variable into the function.

### Expected Output (`variables.php`)

```text
Name: Asha
Name: $name
Marks: 82
New marks: 90
Call number 1
Call number 2
City College
```

---

## 2. Code Walkthrough: `constants.php`

```php
<?php
define("PI", 3.14159);
const COLLEGE = "City College";

$radius = 7;
$area = PI * $radius * $radius;

echo COLLEGE, "\n";
echo "Area: ", round($area, 2), "\n";
echo "Defined? ", defined("PI") ? "yes" : "no", "\n";
echo "Line: ", __LINE__, "\n";
echo "PHP major version: ", PHP_MAJOR_VERSION >= 8 ? "8 or newer" : "old", "\n";
```

### Explanation

- **Defining constants**: Constants have **no `$`** and are written in `UPPERCASE` by convention.
  - `define("PI", 3.14159);` creates a constant at runtime (can be used inside `if` blocks).
  - `const COLLEGE = "City College";` creates a constant at compile time (can also be used inside classes).
- **`round($area, 2)`**: Rounds the calculated circle area (`153.93791`) to 2 decimal places (`153.94`).
- **`defined("PI")`**: Checks whether a constant named `"PI"` exists (returns `true` or `false`).
- **Magic & predefined constants**:
  - `__LINE__` automatically gives the current line number in the file (`11`).
  - `PHP_MAJOR_VERSION` is a built-in constant holding the major PHP version number (e.g., `8`).

### Expected Output (`constants.php`)

```text
City College
Area: 153.94
Defined? yes
Line: 11
PHP major version: 8 or newer
```

# 03 — Data Types, Operators, and Expressions

This folder covers every PHP data type, type conversion, all common operators, operator precedence, and PHP 8's `match` expression.

## How to Run

```bash
php 03-data-types-and-operators/datatypes.php
php 03-data-types-and-operators/operators.php
php 03-data-types-and-operators/expressions.php
```

---

## 1. Code Walkthrough: `datatypes.php`

```php
<?php
$age     = 19;
$price   = 49.5;
$title   = "PHP";
$passed  = true;
$subject = ["PHP", "DBMS"];
$nothing = null;

class Student
{
    public string $name = "Ravi";
}
$student = new Student();

var_dump($age);
var_dump($price);
var_dump($title);
var_dump($passed);
var_dump($subject);
var_dump($nothing);
var_dump($student);

$file = fopen(__FILE__, "r");
echo gettype($file), "\n";
fclose($file);

// Type juggling and casting
var_dump("5" + 10);
var_dump((int) "42 apples");
var_dump((string) 3.5);
var_dump((bool) "0");
```

### Explanation

- **Scalar types (single values)**:
  - `int` (`19`), `float` (`49.5`), `string` (`"PHP"`), `bool` (`true` or `false`).
- **Compound & Special types**:
  - `array` (`["PHP", "DBMS"]`), `object` (`new Student()`), `null` (no value), and `resource` (an external handle returned by `fopen()`).
- **Inspecting types**:
  - `var_dump($x)` prints both the type and value.
  - `gettype($file)` returns the type name as a string (`"resource"`).
- **Type juggling & casting**:
  - `"5" + 10` automatically converts `"5"` to `5` and gives `int(15)`.
  - `(int) "42 apples"` forces conversion to `int(42)`.
  - `(string) 3.5` becomes `string(3) "3.5"`.
  - `(bool) "0"` becomes `bool(false)` (both `""` and `"0"` count as `false` in PHP).

---

## 2. Code Walkthrough: `operators.php`

```php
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
```

### Explanation

- **Arithmetic (`+`, `-`, `*`, `/`, `%`, `**`)**: Basic math; `%` is remainder (`17 % 5 = 2`) and `**` is power (`5 ** 2 = 25`).
- **Assignment (`+=`, `-=`, `*=`, `/=`)**: Shorthand for updating `$t` in place (`10 -> 15 -> 12 -> 24 -> 6`).
- **Comparison (`==` vs `===`, `<=>`)**:
  - `10 == "10"` is `true` (same value), but `10 === "10"` is `false` (different types: `int` vs `string`).
  - `<=>` (spaceship) returns `1` if left > right, `0` if equal, `-1` if left < right.
- **Increment / Decrement (`++`, `--`)**: `$i++` prints first then adds 1 (`5`), while `++$i` adds 1 first then prints (`7`).
- **Logical (`&&`, `||`, `!`, `xor`)**: `&&` (both true), `||` (at least one true), `!` (negate), `xor` (exactly one true).
- **String (`.`, `.=`)**: Joins strings together (`"Web Development"`).
- **Ternary (`?:`) & Null Coalescing (`??`)**:
  - `$a % 2 == 0 ? "even" : "odd"` picks `"odd"` because `17` is odd.
  - `$_GET["user"] ?? "guest"` falls back to `"guest"` when `"user"` is missing or `null`.
- **Array union (`+`)**: Combines arrays; on matching keys (like key `1`), the left array wins (`"b"` stays).
- **Bitwise (`&`, `|`, `^`, `~`, `<<`, `>>`)**: Operates on binary bits (`6` is `110`, `3` is `011`).

---

## 3. Code Walkthrough: `expressions.php`

```php
<?php
echo 2 + 3 * 4, "\n";
echo (2 + 3) * 4, "\n";
echo 20 - 8 - 2, "\n";
echo 2 ** 3 ** 2, "\n";

$x = $y = 7;                  // assignment is an expression too
echo $x + $y, "\n";

$marks = 68;
$grade = match (true) {
    $marks >= 75 => "Distinction",
    $marks >= 40 => "Pass",
    default      => "Fail",
};
echo $grade, "\n";
```

### Explanation

- **Operator Precedence**:
  - `2 + 3 * 4` evaluates `3 * 4` first -> `14`. Brackets `(2 + 3) * 4` force addition first -> `20`.
  - `20 - 8 - 2` evaluates left-to-right -> `10`.
  - `2 ** 3 ** 2` evaluates right-to-left (`2 ** 9`) -> `512`.
- **Chained Assignment**: `$x = $y = 7;` sets `$y` to `7`, and since assignment returns the assigned value, `$x` also becomes `7` (`$x + $y` prints `14`).
- **`match` expression (PHP 8.0+)**: Checks each condition in order and returns the matching string (`"Pass"` for `$marks = 68`).

### Expected Output (`expressions.php`)

```text
14
20
10
512
14
Pass
```

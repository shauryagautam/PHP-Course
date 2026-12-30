# 05 — Functions

This folder covers defining functions, parameters, default values, return types, **call by value vs. call by reference**, and **recursive functions**.

## How to Run

```bash
php 05-functions/functions.php
php 05-functions/call_by_value_ref.php
php 05-functions/recursion.php
```

---

## 1. Code Walkthrough: `functions.php`

```php
<?php
// Simple function without parameters
function greet()
{
    echo "Welcome to PHP Functions!\n";
}
greet();

// Function with parameters and default value
function greetStudent($name, $course = "PHP")
{
    echo "Hello $name, enrolled in $course.\n";
}
greetStudent("Asha");
greetStudent("Ravi", "Web Dev");

// Function with return value and type declarations
function addNumbers(int $a, int $b): int
{
    return $a + $b;
}
$sum = addNumbers(12, 8);
echo "Sum: $sum\n";
```

### Explanation

- **`function name(...)`**: Groups reusable code under a name. Calling `greet()` runs the block inside it.
- **Default parameter (`$course = "PHP"`)**: If the caller omits the second argument (`greetStudent("Asha")`), PHP uses `"PHP"`.
- **`return` & Type hints (`int $a, int $b): int`)**: Sends a value back to the caller and specifies that `$a`, `$b`, and the returned result are integers.

### Expected Output (`functions.php`)

```text
Welcome to PHP Functions!
Hello Asha, enrolled in PHP.
Hello Ravi, enrolled in Web Dev.
Sum: 20
```

---

## 2. Code Walkthrough: `call_by_value_ref.php`

```php
<?php
// Call by value: receives a copy; original variable is unchanged
function addTenByValue($num)
{
    $num += 10;
    echo "Inside addTenByValue: $num\n";
}

$x = 5;
addTenByValue($x);
echo "After call by value, \$x = $x\n";

// Call by reference (&): modifies the original variable directly
function addTenByReference(&$num)
{
    $num += 10;
    echo "Inside addTenByReference: $num\n";
}

$y = 5;
addTenByReference($y);
echo "After call by reference, \$y = $y\n";

// Practical example: swapping two variables
function swap(&$a, &$b)
{
    $temp = $a;
    $a = $b;
    $b = $temp;
}

$first = 10;
$second = 20;
swap($first, $second);
echo "Swapped: first = $first, second = $second\n";
```

### Explanation

- **Call by Value (default)**: PHP passes a *copy* of `$x` into `$num`. Changing `$num` inside `addTenByValue()` leaves `$x` as `5`.
- **Call by Reference (`&$num`)**: The `&` symbol links `$num` directly to `$y` in memory. Changing `$num` also changes `$y` to `15`.
- **`swap(&$a, &$b)`**: Uses references so the function can swap `$first` and `$second` in the caller's scope.

### Expected Output (`call_by_value_ref.php`)

```text
Inside addTenByValue: 15
After call by value, $x = 5
Inside addTenByReference: 15
After call by reference, $y = 15
Swapped: first = 20, second = 10
```

---

## 3. Code Walkthrough: `recursion.php`

```php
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
```

### Explanation

- **Recursion**: A function that calls itself to solve a smaller version of the same problem (`factorial(5)` -> `5 * factorial(4)` -> ... -> `1`).
- **Base Case**: Every recursive function must have a stopping condition (`if ($n <= 1)` or `if ($n <= 0)`), otherwise it would loop forever.

### Expected Output (`recursion.php`)

```text
Factorial of 5: 120
5 4 3 2 1 Done!
```

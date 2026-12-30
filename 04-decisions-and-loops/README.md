# 04 — Decisions and Loops

This folder covers conditional branching (`if`/`elseif`/`else`, `switch`), repetitive tasks with loops (`while`, `do...while`, `for`, `foreach`, `break`, `continue`), and mixing decisions and loops with HTML.

## How to Run

```bash
php 04-decisions-and-loops/decisions.php
php 04-decisions-and-loops/loops.php
php -S 0.0.0.0:8080 -t 04-decisions-and-loops
```

For `html_mix.php`, start the server above and open `http://localhost:8080/html_mix.php`.

---

## 1. Code Walkthrough: `decisions.php`

```php
<?php
// Making decisions with if / elseif / else
$marks = 72;

if ($marks >= 75) {
    echo "Grade: Distinction\n";
} elseif ($marks >= 60) {
    echo "Grade: First Class\n";
} elseif ($marks >= 40) {
    echo "Grade: Pass\n";
} else {
    echo "Grade: Fail\n";
}

// Nested if
$age = 20;
$hasId = true;
if ($age >= 18) {
    if ($hasId) {
        echo "Entry allowed\n";
    } else {
        echo "ID required\n";
    }
}

// switch statement
$day = "Wed";
switch ($day) {
    case "Mon":
        echo "Start of the week\n";
        break;
    case "Wed":
        echo "Midweek\n";
        break;
    case "Fri":
        echo "Almost weekend\n";
        break;
    default:
        echo "Regular day\n";
}
```

### Explanation

- **`if / elseif / else`**: Checks conditions from top to bottom and runs the first block whose condition is `true`.
- **Nested `if`**: An `if` inside another `if` lets you check a second condition (`$hasId`) only after the first (`$age >= 18`) passes.
- **`switch`**: Compares `$day` against multiple `case` values. Always put `break;` at the end of each `case` so execution doesn't fall through to the next case.

### Expected Output (`decisions.php`)

```text
Grade: First Class
Entry allowed
Midweek
```

---

## 2. Code Walkthrough: `loops.php`

```php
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
```

### Explanation

- **`while`**: Checks the condition *before* each iteration.
- **`do...while`**: Runs the body *first*, then checks the condition — so `$j = 10` still prints once even though `10 <= 5` is false.
- **`for`**: Combines initialization (`$k = 2`), condition (`$k <= 10`), and step (`$k += 2`) in one line.
- **`foreach`**: Loops over every item in an array, giving both the key/index (`$index`) and value (`$subject`).
- **`continue` & `break`**: `continue` skips the rest of the current iteration; `break` exits the loop completely.

### Expected Output (`loops.php`)

```text
while: 1 2 3 4 5 
do-while: 10 
for: 2 4 6 8 10 
0: PHP
1: DBMS
2: OS
break & continue: 1 3 5 7 
```

---

## 3. Code Walkthrough: `html_mix.php`

```php
<?php
$students = [
    ["name" => "Asha",  "marks" => 85],
    ["name" => "Ravi",  "marks" => 34],
    ["name" => "Meena", "marks" => 67],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Results</title>
</head>
<body>
    <h1>Student Results</h1>
    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>Name</th>
            <th>Marks</th>
            <th>Status</th>
        </tr>
        <?php foreach ($students as $student): ?>
            <tr>
                <td><?= htmlspecialchars($student["name"]) ?></td>
                <td><?= $student["marks"] ?></td>
                <td>
                    <?php if ($student["marks"] >= 40): ?>
                        PASS
                    <?php else: ?>
                        FAIL
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
```

### Explanation

- **Alternative PHP syntax (`:` ... `endforeach;` / `endif;`)**: When mixing PHP with HTML, using `foreach (...): ... endforeach;` and `if (...): ... else: ... endif;` keeps HTML tags clean and easy to read without curly braces `{}` scattered across tags.
- **`<?= ... ?>`**: Short echo tag used to print each student's name and marks directly inside `<td>` cells.

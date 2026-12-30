# Student Marksheet (Unit I Mini-Project)

This mini-project combines Unit I concepts (variables, arithmetic operators, rounding, and the ternary operator) with HTML to render a marksheet in the browser.

## How to Run

Start PHP's built-in web server pointing to this folder:

```bash
php -S 0.0.0.0:8080 -t projects/student-marksheet
```

Then open `http://localhost:8080` in your browser.

---

## Code Walkthrough: `index.php`

```php
<?php
$student = "Meena";
$mark1 = 68;
$mark2 = 64;
$mark3 = 65;

$total = $mark1 + $mark2 + $mark3;
$average = round($total / 3, 2);
$result = ($average >= 40) ? "PASS" : "FAIL";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marksheet: <?= htmlspecialchars($student) ?></title>
</head>
<body>
    <h1>Marksheet: <?= htmlspecialchars($student) ?></h1>
    <p>Total: <?= $total ?></p>
    <p>Average: <?= $average ?></p>
    <p>Result: <?= $result ?></p>
</body>
</html>
```

### Explanation

1. **PHP Logic Block (`<?php ... ?>`)**
   - Stores the student's name (`$student`) and three subject marks (`68`, `64`, `65`).
   - Calculates `$total` (`197`) using `+`.
   - Calculates `$average` (`65.67`) using `/` and `round(..., 2)` to keep two decimal places.
   - Uses the ternary operator (`?:`) to set `$result` to `"PASS"` if `$average >= 40`, otherwise `"FAIL"`.
   - Closes with `?>` because HTML follows immediately below.

2. **HTML Output with Short Echo Tags (`<?= ... ?>`)**
   - `<?= $value ?>` is shorthand for `<?php echo $value ?>`.
   - `htmlspecialchars($student)` safely escapes special HTML characters (like `<` or `&`) before printing user/text data into HTML.

### Expected Browser Output

- Heading: **Marksheet: Meena**
- `Total: 197`
- `Average: 65.67`
- `Result: PASS`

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

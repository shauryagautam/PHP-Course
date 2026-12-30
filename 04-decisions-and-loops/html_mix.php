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

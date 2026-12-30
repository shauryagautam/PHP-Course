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

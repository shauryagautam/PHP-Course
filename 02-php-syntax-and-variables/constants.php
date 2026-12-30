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

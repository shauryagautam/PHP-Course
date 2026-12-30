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

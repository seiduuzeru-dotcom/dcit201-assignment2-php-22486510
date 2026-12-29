<?php
declare(strict_types=1);

// Name: Uzair Seidu
// Student ID: 22486510
// Question 1: Encapsulation Testing

require_once 'StudentRecord.php';

echo "===== STUDENT ACADEMIC RECORD =====\n\n";

// Create student object
$student = new StudentRecord("22486510", "Uzair Seidu");

echo "Student Name: " . $student->getName() . "\n";
echo "Student ID: " . $student->studentId . "\n\n";

// Add valid scores
echo "===== ADDING SCORES =====\n";

var_dump($student->addScore("DCIT 201", 85.0));
var_dump($student->addScore("DCIT 203", 76.0));
var_dump($student->addScore("DCIT 205", 68.0));
var_dump($student->addScore("DCIT 207", 55.0));

// Test invalid score
echo "\n===== TESTING INVALID SCORE =====\n";

var_dump($student->addScore("DCIT 209", 120.0));

// Test duplicate course
echo "\n===== TESTING DUPLICATE COURSE =====\n";

var_dump($student->addScore("DCIT 201", 90.0));

// Test badly formatted course code
echo "\n===== TESTING INVALID COURSE CODE =====\n";

var_dump($student->addScore("dcit201", 80.0));

// Display course information
echo "\n===== ACADEMIC SUMMARY =====\n";

echo "Number of Courses: " . $student->getCourseCount() . "\n";

echo "Average Score: " . $student->getAverage() . "\n";

// Display grades
echo "\n===== COURSE GRADES =====\n";

echo "DCIT 201: " . $student->getGrade("DCIT 201") . "\n";
echo "DCIT 203: " . $student->getGrade("DCIT 203") . "\n";
echo "DCIT 205: " . $student->getGrade("DCIT 205") . "\n";
echo "DCIT 207: " . $student->getGrade("DCIT 207") . "\n";

echo "DCIT 210: " . $student->getGrade("DCIT 210") . "\n";

// Test empty name
echo "\n===== TESTING EMPTY NAME =====\n";

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

// Test accessing private scores
echo "\n===== TESTING PRIVATE PROPERTY =====\n";

try {
    var_dump($student->scores);
} catch (Error $e) {
    echo "Error: Cannot access private scores property.\n";
}

// Test changing readonly student ID
echo "\n===== TESTING READONLY PROPERTY =====\n";

try {
    $student->studentId = "12345678";
} catch (Error $e) {
    echo "Error: Cannot change readonly student ID.\n";
}

echo "\n===== TESTING COMPLETED =====\n";

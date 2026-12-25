<?php

// Start the session
session_start();

// 1. Creating session variables
$_SESSION['student_name'] = "Gaurab";
$_SESSION['course'] = "BCA";
$_SESSION['semester'] = 4;

echo "<h3>Session Created Successfully!</h3>";

// 2. Retrieving session values
echo "<b>Student Information:</b><br>";
echo "Name: " . $_SESSION['student_name'] . "<br>";
echo "Course: " . $_SESSION['course'] . "<br>";
echo "Semester: " . $_SESSION['semester'] . "<br>";

// 3. Destroying the session
session_unset();
session_destroy();

echo "<br>Session Destroyed Successfully!";

?>
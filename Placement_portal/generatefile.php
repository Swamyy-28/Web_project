<?php
require("config.php");

session_name("staff");
session_start();

// Verify session
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: staff_login.php");
    exit;
}

// Initialize default filter values
$filterApplied = false;
$whereClause = "";

// Check if session filters are available
if (isset($_SESSION["cgpa"], $_SESSION["backlog"], $_SESSION["company"])) {
    $cgpa = (float) $_SESSION["cgpa"];
    $backlog = (int) $_SESSION["backlog"];
    $company = $_SESSION["company"];

    $whereClause = "WHERE m.cgpa >= $cgpa AND m.backlogs = $backlog AND p.companyname = '$company'";
    $filterApplied = true;
}

// SQL Query
$query = "SELECT s.regdno, s.name, s.contact, s.email, s.dob, m.backlogs, m.cgpa, p.companyname, p.package 
          FROM student s
          JOIN marks m ON s.regdno = m.regdno
          JOIN package p ON s.regdno = p.regdno
          $whereClause";

$result = $conn->query($query);

// Prepare CSV download
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=students_list.csv');
$output = fopen('php://output', 'w');

// Output column headings
fputcsv($output, ['Regd No', 'Name', 'Contact', 'Email', 'DOB', 'Backlogs', 'CGPA', 'Company', 'Package'], ',', '"', '\\');

// Output data rows
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, [
            $row['regdno'],
            $row['name'],
            "=\"" . $row['contact'] . "\"", // To prevent Excel scientific notation
            $row['email'],
            $row['dob'],
            $row['backlogs'],
            $row['cgpa'],
            $row['companyname'],
            $row['package']
        ], ',', '"', '\\');
    }
} else {
    // No students found
    if ($filterApplied) {
        fputcsv($output, ['No matching students found based on filter.'], ',', '"', '\\');
    } else {
        fputcsv($output, ['No student data available.'], ',', '"', '\\');
    }
}

fclose($output);
exit;
?>

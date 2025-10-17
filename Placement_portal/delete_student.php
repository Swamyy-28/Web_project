<?php
include 'config.php';

if (isset($_GET['regdno'])) {
    $regdno = $conn->real_escape_string($_GET['regdno']);

    $conn->query("DELETE FROM package WHERE regdno = '$regdno'");
    $conn->query("DELETE FROM marks WHERE regdno = '$regdno'");
    $conn->query("DELETE FROM student WHERE regdno = '$regdno'");

    header("Location: display_students.php");
    exit;
} else {
    echo "Invalid request.";
}
?>

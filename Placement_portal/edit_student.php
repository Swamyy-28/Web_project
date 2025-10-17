<?php
include 'config.php';

if (isset($_GET['regdno'])) {
    $regdno = $conn->real_escape_string($_GET['regdno']);

    // Fetch data
    $sql = "SELECT s.*, m.cgpa, m.backlogs, p.companyname, p.package
            FROM student s
            LEFT JOIN marks m ON s.regdno = m.regdno
            LEFT JOIN package p ON s.regdno = p.regdno
            WHERE s.regdno = '$regdno'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
    } else {
        echo "Student not found.";
        exit;
    }
} else if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $regdno = $_POST['regdno'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];
    $dob = $_POST['dob'];
    $cgpa = $_POST['cgpa'];
    $backlogs = $_POST['backlogs'];
    $company = $_POST['companyname'];
    $package = $_POST['package'];

    // Update all tables
    $conn->query("UPDATE student SET name='$name', email='$email', contact='$contact', dob='$dob' WHERE regdno='$regdno'");
    $conn->query("UPDATE marks SET cgpa='$cgpa', backlogs='$backlogs' WHERE regdno='$regdno'");
    $conn->query("UPDATE package SET companyname='$company', package='$package' WHERE regdno='$regdno'");

    header("Location: display_students.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <style>
        body {
            background-color: #f9f9f9;
            font-family: Arial;
        }
        form {
            width: 500px;
            margin: 30px auto;
            background: white;
            padding: 20px;
            box-shadow: 0 0 8px rgba(0,0,0,0.2);
            border-radius: 10px;
        }
        input, label {
            display: block;
            width: 100%;
            margin-bottom: 15px;
        }
        input[type="submit"] {
            width: auto;
            background-color: #007BFF;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
        }
    </style>
</head>
<body>

<h2 style="text-align:center;">Edit Student</h2>

<form method="POST" action="edit_student.php">
    <input type="hidden" name="regdno" value="<?= $row['regdno'] ?>">

    <label>Name</label>
    <input type="text" name="name" value="<?= $row['name'] ?>" required>

    <label>Email</label>
    <input type="email" name="email" value="<?= $row['email'] ?>" required>

    <label>Contact</label>
    <input type="text" name="contact" value="<?= $row['contact'] ?>" required>

    <label>DOB</label>
    <input type="date" name="dob" value="<?= $row['dob'] ?>" required>

    <label>CGPA</label>
    <input type="number" step="0.01" name="cgpa" value="<?= $row['cgpa'] ?>" required>

    <label>Backlogs</label>
    <input type="number" name="backlogs" value="<?= $row['backlogs'] ?>" required>

    <label>Company Name</label>
    <input type="text" name="companyname" value="<?= $row['companyname'] ?>" required>

    <label>Package</label>
    <input type="text" name="package" value="<?= $row['package'] ?>" required>

    <input type="submit" value="Update">
</form>

</body>
</html>

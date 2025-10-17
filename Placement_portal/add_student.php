<?php
include('config.php'); // Make sure your config.php connects to the database

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $regdno = $_POST['regdno'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];
    $dob_raw = $_POST['dob'];
    $password = $_POST['password'];
    $cgpa = $_POST['cgpa'];
    $backlogs = $_POST['backlogs'];
    $company = $_POST['company'];
    $package = $_POST['package'];
    $file = ''; // Optional, for future file upload

    // Convert DOB format from dd-mm-yyyy to yyyy-mm-dd
    $dob = DateTime::createFromFormat('d-m-Y', $dob_raw)->format('Y-m-d');

    // Check if student already exists
    $check = "SELECT * FROM student WHERE regdno = '$regdno'";
    $result = mysqli_query($conn, $check);

    if (mysqli_num_rows($result) > 0) {
        echo "<script>alert('Student with this Regd No already exists!');</script>";
    } else {
        $sql = "INSERT INTO student (regdno, name, email, contact, dob, password) 
                VALUES ('$regdno', '$name', '$email', '$contact', '$dob', '$password')";

        if (mysqli_query($conn, $sql)) {
            $sql_marks = "INSERT INTO marks (regdno, cgpa, backlogs) 
                          VALUES ('$regdno', '$cgpa', '$backlogs')";
            mysqli_query($conn, $sql_marks);

            $sql_package = "INSERT INTO package (regdno, companyname, package, file) 
                            VALUES ('$regdno', '$company', '$package', '$file')";
            mysqli_query($conn, $sql_package);

            echo "<script>alert('Student added successfully!');</script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Student</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #f4faff;
            font-family: 'Segoe UI', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        .form-container {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 18px rgba(0,0,0,0.15);
            width: 400px;
        }

        h2 {
            text-align: center;
            color: #0072ff;
            margin-bottom: 20px;
        }

        label {
            font-weight: 600;
            margin-top: 12px;
            display: block;
        }

        input[type="text"],
        input[type="email"],
        input[type="number"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        input[type="submit"] {
            margin-top: 20px;
            width: 100%;
            background-color: #0072ff;
            color: white;
            border: none;
            padding: 12px;
            font-size: 16px;
            border-radius: 6px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #005ccc;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Add New Student</h2>
    <form method="POST">
        <label>Enter Regd No</label>
        <input type="text" name="regdno" required>

        <label>Name / Full Name</label>
        <input type="text" name="name" required>

        <label>Email Address</label>
        <input type="email" name="email" required>

        <label>Phone Number</label>
        <input type="text" name="contact" required>

        <label>Date of Birth (dd-mm-yyyy)</label>
        <input type="text" name="dob" placeholder="dd-mm-yyyy" required>

        <label>Choose a Password</label>
        <input type="password" name="password" required>

        <label>CGPA</label>
        <input type="number" step="0.01" name="cgpa" required>

        <label>Backlogs</label>
        <input type="number" name="backlogs" required>

        <label>Company</label>
        <input type="text" name="company" required>

        <label>Package</label>
        <input type="text" name="package" required>

        <input type="submit" value="Add Student">
    </form>
</div>

</body>
</html>

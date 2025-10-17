<?php
include 'config.php';
session_name("staff");
session_start();

// Check if staff is logged in
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: staff_login.php");
    exit;
}

// Initialize variables
$rows = [];
$company = '';

// Check if form data is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $backlog = (int) $_POST['backlogs'];
    $cgpa = (float) $_POST['cgpa'];
    $company = $conn->real_escape_string($_POST['company']);

    // Filter students based on CGPA, backlogs, and company
    $sql = "SELECT s.regdno, s.name, s.contact, s.email, s.dob, m.backlogs, m.cgpa, p.companyname, p.package 
            FROM student s
            JOIN marks m ON s.regdno = m.regdno
            JOIN package p ON s.regdno = p.regdno
            WHERE m.cgpa >= $cgpa AND m.backlogs = $backlog AND p.companyname = '$company'";

    // Insert company into 'company' table if not already exists
    $query = "INSERT INTO company(companyname) 
              SELECT * FROM (SELECT '$company') AS tmp 
              WHERE NOT EXISTS (SELECT companyname FROM company WHERE companyname = '$company')";
    $conn->query($query);

    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        $rows = $result->fetch_all(MYSQLI_ASSOC);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Placement Details</title>
    <link type="text/css" rel="stylesheet" href="stylesheet.css">
    <style>
        body {
            background: linear-gradient(to right, #d7e1ec, #f0f4f8);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            color: #333;
        }
        .top-bar {
            background: #ffffff;
            border-bottom: 1px solid #ccc;
            padding: 10px 20px;
            text-align: right;
        }
        .top-bar img {
            vertical-align: middle;
            cursor: pointer;
        }
        h2 {
            text-align: center;
            margin: 30px 0 10px;
            color: #2c3e50;
        }
        .link-center {
            text-align: center;
            margin: 20px 0;
        }
        .btn-link {
            background-color: #3498db;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 16px;
            transition: background-color 0.3s;
        }
        .btn-link:hover {
            background-color: #2980b9;
        }
        table {
            width: 90%;
            margin: 30px auto;
            border-collapse: collapse;
            background: #ffffff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        th, td {
            padding: 15px;
            border-bottom: 1px solid #ddd;
            text-align: center;
            font-size: 15px;
        }
        th {
            background-color: #e3f2fd;
            color: #333;
        }
        tr:hover {
            background-color: #f1f9ff;
        }
        .download-section {
            text-align: center;
            margin: 40px 0;
        }
        .download-btn {
            background-color: #3498db;
            color: white;
            padding: 12px 30px;
            border-radius: 8px;
            font-size: 16px;
            text-decoration: none;
            transition: background-color 0.3s;
        }
        .download-btn:hover {
            background-color: #2980b9;
        }
        @media (max-width: 768px) {
            table, th, td {
                font-size: 13px;
            }
            .btn-link {
                font-size: 14px;
                padding: 8px 16px;
            }
            h2 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>

    <div class="top-bar">
        <a href="staff_logout.php" title="Logout">
            <img src="signout.jpg" alt="Sign Out" width="24" height="24">
        </a>
    </div>

    <h2>Student Details for Company: <?php echo htmlspecialchars($company ?? 'N/A'); ?></h2>

    <div class="link-center">
        <a href="display_students.php" class="btn-link">View All Students</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Regd No</th>
                <th>Name</th>
                <th>Contact</th>
                <th>Email</th>
                <th>DOB</th>
                <th>Backlogs</th>
                <th>CGPA</th>
                <th>Company</th>
                <th>Package</th>
            </tr>
        </thead>
        <tbody>
        <?php if (!empty($rows)) : ?>
            <?php foreach ($rows as $row) : ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['regdno']); ?></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['contact']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars($row['dob']); ?></td>
                    <td><?php echo htmlspecialchars($row['backlogs']); ?></td>
                    <td><?php echo htmlspecialchars($row['cgpa']); ?></td>
                    <td><?php echo htmlspecialchars($row['companyname']); ?></td>
                    <td><?php echo htmlspecialchars($row['package']); ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else : ?>
            <tr><td colspan="9">No matching student records found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>

    <div class="download-section">
        <a href="generatefile.php" class="download-btn" title="Download File">Download</a>
    </div>

</body>
</html>

<?php
$conn->close();
?>

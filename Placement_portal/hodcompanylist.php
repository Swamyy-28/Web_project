<?php
include 'config.php';
session_name("hod");
session_start();

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: hod_login.php");
    exit;
}

$backlog = (int) $_POST['backlogs'];
$cgpa = (float) $_POST['cgpa'];
$company = $conn->real_escape_string($_POST['company']);

$_SESSION["cgpa"] = $cgpa;
$_SESSION["backlog"] = $backlog;
$_SESSION["company"] = $company;

// Insert company if not already exists
$query = "INSERT INTO company(companyname) 
          SELECT * FROM (SELECT '$company') AS tmp 
          WHERE NOT EXISTS (SELECT companyname FROM company WHERE companyname = '$company')";
$conn->query($query);

// Fetch students who meet CGPA, backlog, and placed in selected company
$sql = "SELECT s.regdno, s.name, s.contact, s.email, s.dob, m.backlogs, m.cgpa, p.companyname, p.package 
        FROM student s
        JOIN marks m ON s.regdno = m.regdno
        JOIN package p ON s.regdno = p.regdno
        WHERE m.cgpa >= $cgpa AND m.backlogs = $backlog AND p.companyname = '$company'";

$result = $conn->query($sql);
$rows = [];

if ($result && $result->num_rows > 0) {
    $rows = $result->fetch_all(MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html>
<head>
    <link type="text/css" rel="stylesheet" href="stylesheet.css">
    <style>
        td, th {
            border: 1px solid black;
            padding: 10px;
            text-align: center;
        }
        table {
            margin: 0 auto;
            border-collapse: collapse;
            width: 90%;
            background-color: #f0f0f0;
        }
        body {
            background-color: #eaeaea;
            font-family: Arial, sans-serif;
        }
        h2 {
            text-align: center;
        }
    </style>
</head>
<body>
    <p style="text-align:right;">
        <a href="hod_logout.php"><img src="signout.jpg" alt="signout" width="20" height="20"></a>
    </p>

    <h2>Placed Students for Company: <?php echo htmlspecialchars($company); ?></h2>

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
        <?php
        if (!empty($rows)) {
            foreach ($rows as $row) {
                echo "<tr>
                        <td>{$row['regdno']}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['contact']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['dob']}</td>
                        <td>{$row['backlogs']}</td>
                        <td>{$row['cgpa']}</td>
                        <td>{$row['companyname']}</td>
                        <td>{$row['package']}</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='9'>No matching student records found.</td></tr>";
        }
        ?>
        </tbody>
    </table>
</body>
</html>

<?php
$conn->close();
?>

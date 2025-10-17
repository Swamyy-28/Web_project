<?php
include 'config.php';

// Fetch student data
$sql = "SELECT 
            s.regdno, s.name, s.email, s.contact, s.dob,
            m.cgpa, m.backlogs,
            p.companyname, p.package
        FROM student s
        LEFT JOIN marks m ON s.regdno = m.regdno
        LEFT JOIN package p ON s.regdno = p.regdno";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student List</title>
    <style>
        body {
            background-color: #f0f0f0;
            font-family: Arial;
        }
        h2 {
            text-align: center;
        }
        table {
            width: 95%;
            margin: 30px auto;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 10px;
            border: 1px solid #444;
            text-align: center;
        }
        th {
            background-color: #008cba;
            color: white;
        }
        .action-btn {
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 5px;
            color: white;
        }
        .edit-btn {
            background-color: #28a745;
        }
        .delete-btn {
            background-color: #dc3545;
        }
        .edit-btn:hover, .delete-btn:hover {
            opacity: 0.8;
        }
    </style>
</head>
<body>

<h2>All Student Details</h2>

<table>
    <tr>
        <th>Regd No</th>
        <th>Name</th>
        <th>Email</th>
        <th>Contact</th>
        <th>DOB</th>
        <th>CGPA</th>
        <th>Backlogs</th>
        <th>Company</th>
        <th>Package</th>
        <th>Actions</th>
    </tr>

    <?php
    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['regdno']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['contact']}</td>
                    <td>{$row['dob']}</td>
                    <td>" . ($row['cgpa'] ?? 'N/A') . "</td>
                    <td>" . ($row['backlogs'] ?? 'N/A') . "</td>
                    <td>" . ($row['companyname'] ?? 'N/A') . "</td>
                    <td>" . ($row['package'] ?? 'N/A') . "</td>
                    <td>
                        <a href='edit_student.php?regdno={$row['regdno']}' class='action-btn edit-btn'>Edit</a>
                        <a href='delete_student.php?regdno={$row['regdno']}' class='action-btn delete-btn' onclick=\"return confirm('Are you sure?');\">Delete</a>
                    </td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='10'>No data found</td></tr>";
    }

    $conn->close();
    ?>
</table>

</body>
</html>

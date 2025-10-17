<?php
include('config.php');

$students = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $company = $_POST['company'];
    $min_cgpa = $_POST['cgpa'];
    $max_backlogs = $_POST['backlogs'];

    $query = "SELECT student.regdno, student.name, student.email, student.contact, student.dob,
                     marks.cgpa, marks.backlogs, package.companyname, package.package
              FROM student
              JOIN marks ON student.regdno = marks.regdno
              JOIN package ON student.regdno = package.regdno
              WHERE package.companyname = '$company'
              AND marks.cgpa >= '$min_cgpa'
              AND marks.backlogs <= '$max_backlogs'";

    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $students[] = $row;
        }
    } else {
        $message = "No students found matching the criteria.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Filter Students</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f2f6fc;
            padding: 30px;
        }

        .form-box {
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            max-width: 500px;
            margin: 0 auto 30px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .form-box h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #2c3e50;
        }

        label {
            display: block;
            margin-top: 10px;
            font-weight: 600;
            font-size: 14px;
        }

        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 8px 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        input[type="submit"] {
            margin-top: 20px;
            width: 100%;
            background-color: #3498db;
            color: white;
            border: none;
            padding: 10px;
            font-size: 15px;
            font-weight: bold;
            border-radius: 6px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #2980b9;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: #fff;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        }

        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background-color: #3498db;
            color: white;
        }

        .message {
            text-align: center;
            margin-top: 20px;
            font-weight: bold;
            color: #888;
        }
    </style>
</head>
<body>

<div class="form-box">
    <h2>Search Students by Criteria</h2>
    <form method="POST">
        <label>Company Name:</label>
        <input type="text" name="company" required>

        <label>Minimum CGPA:</label>
        <input type="number" step="0.01" name="cgpa" required>

        <label>Maximum Backlogs:</label>
        <input type="number" name="backlogs" required>

        <input type="submit" value="Search Students">
    </form>
</div>

<?php if (!empty($students)): ?>
    <table>
        <tr>
            <th>Regd No</th>
            <th>Name</th>
            <th>Email</th>
            <th>CGPA</th>
            <th>Backlogs</th>
            <th>Company</th>
            <th>Package</th>
        </tr>
        <?php foreach ($students as $s): ?>
            <tr>
                <td><?= $s['regdno'] ?></td>
                <td><?= $s['name'] ?></td>
                <td><?= $s['email'] ?></td>
                <td><?= $s['cgpa'] ?></td>
                <td><?= $s['backlogs'] ?></td>
                <td><?= $s['companyname'] ?></td>
                <td><?= $s['package'] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php elseif (isset($message)): ?>
    <div class="message"><?= $message ?></div>
<?php endif; ?>

</body>
</html>

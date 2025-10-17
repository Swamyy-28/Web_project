<?php
session_start();

// Check if the user is logged in, otherwise redirect to login page
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: student_login.php");
    exit;
}

include 'config.php'; // Include the database connection file

// Define an error message variable
$errorMessage = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $title = mysqli_real_escape_string($conn, $_POST["title"]);
    $id = mysqli_real_escape_string($conn, $_POST["id"]);
    $pac = mysqli_real_escape_string($conn, $_POST["pac"]);
    $regdno = $_SESSION["num"]; // Assuming regdno is stored in session

    // Handle file upload
    if (isset($_FILES["file"]) && $_FILES["file"]["error"] == 0) {
        $fileName = basename($_FILES["file"]["name"]);
        $fileTmpName = $_FILES["file"]["tmp_name"];
        $fileSize = $_FILES["file"]["size"];

        $allowedTypes = ['pdf'];
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        // Validate file type and size
        if (in_array($fileExt, $allowedTypes)) {
            if ($fileSize <= 5 * 1024 * 1024) { // Max 5MB limit

                // Set the path where the file will be stored
                $uploadPath = __DIR__ . '/' . $fileName; // The file will be stored in the same directory

                // Move the uploaded file to the server
                if (move_uploaded_file($fileTmpName, $uploadPath)) {
                    // Insert data into the database
                    $sql = "INSERT INTO package (regdno, id, companyname, package, file) 
                            VALUES ('$regdno', '$id', '$title', '$pac', '$fileName')";

                    if (mysqli_query($conn, $sql)) {
                        echo "<div style='text-align:center; margin-top:20px;'>";
                        echo "<h2 style='color:green;'>Offer Letter Uploaded Successfully!</h2>";
                        echo "<p><strong>Company:</strong> " . htmlspecialchars($title) . "</p>";
                        echo "<p><strong>Package:</strong> " . htmlspecialchars($pac) . " LPA</p>";
                        echo "<p><strong>Offer Letter Preview:</strong></p>";
                        echo "<embed src='" . htmlspecialchars($fileName) . "' width='60%' height='600px' type='application/pdf'>";
                        echo "<br><br>";
                        echo "<a href='update_placement.php' style='text-decoration:none; font-size:18px; color:#3498db;'>← Back to Placement Page</a>";
                        echo "</div>";
                    } else {
                        $errorMessage = "❌ Database error: " . mysqli_error($conn);
                    }
                } else {
                    $errorMessage = "❌ Failed to move uploaded file.";
                }
            } else {
                $errorMessage = "❌ File is too large. Max 5MB allowed.";
            }
        } else {
            $errorMessage = "❌ Invalid file type. Only PDF allowed.";
        }
    } else {
        $errorMessage = "❌ File upload error. Code: " . $_FILES["file"]["error"];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Student Profile - Placement Upload</title>
    <link type="text/css" rel="stylesheet" href="stylesheet.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f4f8;
            margin: 0;
            padding: 0;
        }
        #student {
            margin: 50px auto;
            padding: 20px;
            background: white;
            width: 60%;
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
            border-radius: 10px;
        }
        table {
            margin: auto;
        }
        td {
            padding: 10px;
            font-size: 16px;
        }
        input[type="text"], input[type="number"], input[type="file"] {
            padding: 8px;
            width: 250px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        h2 {
            text-align: center;
            color: #2c3e50;
        }
        p {
            margin: 10px 20px;
        }
        .button img {
            vertical-align: middle;
        }
        .error-message {
            color: red;
            text-align: center;
        }
    </style>
</head>
<body>

<div id="student">
    <p style="text-align:right;">
        <a href="student_logout.php" class="button"><img src="signout.jpg" alt="Sign Out" width="20" height="20"></a>
    </p>

    <?php
    // Display error message if there was an issue
    if ($errorMessage != "") {
        echo "<div class='error-message'>$errorMessage</div>";
    }
    ?>

    <form action="" method="post" enctype="multipart/form-data">
        <h2>Placement Updation</h2>
        <table>
            <tr>
                <td>OfferLetter ID:</td>
                <td><input type="number" name="id" placeholder="252x..xx" required></td>
            </tr>
            <tr>
                <td>Company Name:</td>
                <td><input type="text" name="title" placeholder="Infosys" required></td>
            </tr>
            <tr>
                <td>Package (in LPA):</td>
                <td><input type="number" name="pac" step="0.01" min="0" max="99" placeholder="10" required></td>
            </tr>
            <tr>
                <td>Offer Letter (PDF):</td>
                <td><input type="file" name="file" accept="application/pdf" required></td>
            </tr>
            <tr>
                <td colspan="2" style="text-align:center; padding-top: 20px;">
                    <input type="submit" id="submit" value="Submit" name="submit" style="display:none;">
                    <label for="submit">
                        <img src="upload1.jpg" alt="Submit" width="80" height="40">
                    </label>
                    &nbsp;&nbsp;
                    <input type="reset" id="reset" style="display:none;">
                    <label for="reset">
                        <img src="reset1.jpg" alt="Reset" width="80" height="30">
                    </label>
                </td>
            </tr>
        </table>
    </form>
</div>

</body>
</html>

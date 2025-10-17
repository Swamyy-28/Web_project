<?php
session_start();

// Optional: restrict access only to logged-in users
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: student_login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Help - Placement Portal</title>
    <link rel="stylesheet" href="stylesheet.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #eef2f3;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 900px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        h1, h2 {
            color: #2e3b4e;
        }
        .faq {
            margin-top: 20px;
        }
        .faq-item {
            margin-bottom: 15px;
        }
        .faq-item h3 {
            margin: 0;
            color: #1e88e5;
        }
        .faq-item p {
            margin: 5px 0 0;
            color: #555;
        }
        .contact {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ccc;
        }
        .back-link {
            text-align: center;
            margin-top: 40px;
        }
        .back-link a {
            color: #1e88e5;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Help & Support</h1>
        <p>Welcome to the Placement Portal Help Page. Here you'll find answers to common questions and how to get support if needed.</p>

        <div class="faq">
            <h2>Frequently Asked Questions</h2>

            <div class="faq-item">
                <h3>How do I upload my placement offer letter?</h3>
                <p>After logging in, navigate to "Update Placement", fill the required details, and upload a PDF file of your offer letter.</p>
            </div>

            <div class="faq-item">
                <h3>I forgot my password. How can I recover it?</h3>
                <p>Click on "Forgot Password" on the login page or contact the system admin for assistance.</p>
            </div>

            <div class="faq-item">
                <h3>What file types can I upload?</h3>
                <p>Currently, only PDF files up to 5MB in size are allowed.</p>
            </div>

            <div class="faq-item">
                <h3>Can I update my personal details?</h3>
                <p>Students can update limited details through their profile page. For major changes, contact admin support.</p>
            </div>
        </div>

        <div class="contact">
            <h2>Need More Help?</h2>
            <p>If you can't find the answer here, reach out to our support team:</p>
            <ul>
                <li>Email: support@placementportal.com</li>
                <li>Phone: +91 98765 43210</li>
                <li>Support Hours: 10 AM – 5 PM, Monday to Friday</li>
            </ul>
        </div>

        <div class="back-link">
            <a href="student_dashboard.php">← Back to Dashboard</a>
        </div>
    </div>
</body>
</html>

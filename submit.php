<?php
function safe($value) { return htmlspecialchars(trim($value ?? ""), ENT_QUOTES, "UTF-8"); }
if ($_SERVER["REQUEST_METHOD"] !== "POST") { header("Location: index.html"); exit; }
$name=safe($_POST["name"]); $email=safe($_POST["email"]); $phone=safe($_POST["phone"]);
$dob=safe($_POST["dob"]); $gender=safe($_POST["gender"]); $course=safe($_POST["course"]); $address=safe($_POST["address"]);
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Application Submitted</title><link rel="stylesheet" href="style.css"></head><body>
<header><h1>Registration Successful</h1><p>Your submitted information</p></header>
<main class="result"><h2>Applicant Details</h2>
<table><tr><th>Full Name</th><td><?php echo $name; ?></td></tr><tr><th>Email</th><td><?php echo $email; ?></td></tr>
<tr><th>Phone</th><td><?php echo $phone; ?></td></tr><tr><th>Date of Birth</th><td><?php echo $dob; ?></td></tr>
<tr><th>Gender</th><td><?php echo $gender; ?></td></tr><tr><th>Course</th><td><?php echo $course; ?></td></tr>
<tr><th>Address</th><td><?php echo nl2br($address); ?></td></tr></table>
<p class="success">Your application has been received successfully.</p><a href="index.html">Submit another application</a></main><footer>Online Registration Demo</footer></body></html>

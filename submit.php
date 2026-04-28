<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize data
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $experience = htmlspecialchars($_POST['experience']);
    $job_title = htmlspecialchars($_POST['job_title']);

    echo "<h1>Registration Received</h1>";
    echo "<p>Thank you, $name. We will contact you at $email or $phone regarding your $job_title application.</p>";
    echo "<p><strong>Experience Level:</strong> $experience</p>";
} else {
    echo "Access Denied.";
}
?>
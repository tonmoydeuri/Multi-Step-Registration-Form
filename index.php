<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Professional Multi-Step Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-container">
    <div class="progress-container">
        <div class="progress-bar" id="progressBar"></div>
    </div>

    <form id="multiStepForm" action="submit.php" method="POST">
        
        <div class="form-step active">
            <h2>Personal Info</h2>
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="date" name="dob" required title="Date of Birth">
            <div class="btn-group">
                <button type="button" class="next-btn">Next</button>
            </div>
        </div>

        <div class="form-step">
            <h2>Contact Details</h2>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="tel" name="phone" placeholder="Phone Number (e.g., +123456789)" required pattern="[0-9]{10,}">
            <div class="btn-group">
                <button type="button" class="prev-btn">Previous</button>
                <button type="button" class="next-btn">Next</button>
            </div>
        </div>

        <div class="form-step">
            <h2>Professional Details</h2>
            <select name="experience" required>
                <option value="" disabled selected>Work Experience</option>
                <option value="entry">Entry Level (0-2 years)</option>
                <option value="mid">Mid Level (2-5 years)</option>
                <option value="senior">Senior Level (5+ years)</option>
            </select>
            <input type="text" name="job_title" placeholder="Current Job Title" required>
            <div class="btn-group">
                <button type="button" class="prev-btn">Previous</button>
                <button type="button" class="next-btn">Next</button>
            </div>
        </div>

        <div class="form-step">
            <h2>Social Profiles</h2>
            <input type="url" name="linkedin" placeholder="LinkedIn URL (Optional)">
            <input type="url" name="website" placeholder="Portfolio Website (Optional)">
            <div class="btn-group">
                <button type="button" class="prev-btn">Previous</button>
                <button type="button" class="next-btn">Next</button>
            </div>
        </div>

        <div class="form-step">
            <h2>Security</h2>
            <input type="password" name="password" placeholder="Create Password" required minlength="8">
            <input type="password" name="confirm_password" placeholder="Confirm Password" required>
            <div class="btn-group">
                <button type="button" class="prev-btn">Previous</button>
                <button type="submit">Complete Registration</button>
            </div>
        </div>

    </form>
</div>

<script src="script.js"></script>
</body>
</html>
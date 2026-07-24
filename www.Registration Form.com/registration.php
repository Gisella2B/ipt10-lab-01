<?php
/**
 * register.php
 * IPT10 - Integrative Programming and Technologies
 * Registration Form Page
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>IPT10 - Registration Form</title>
    <link rel="icon" href="css auf.png">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">

        <div class="logo-wrapper">
            <img src="css auf.png" alt="AUF Logo" class="logo">
        </div>

        <h1>Registration Form</h1>

        <?php
        if (isset($_GET['error']) && $_GET['error'] === 'missing_fields') {
            echo '<p class="error-message">Please fill out all required fields (Name and Email) before submitting.</p>';
        }
        ?>

        <form action="summary.php" method="POST">

            <div class="form-group">
                <label for="name">Name <span class="required">*</span></label>
                <input type="text" id="name" name="name" placeholder="Enter your full name" required>
            </div>

            <div class="form-group">
                <label for="dob">Date of Birth</label>
                <input type="date" id="dob" name="dob">
            </div>

            <div class="form-group">
                <label>Sex</label>
                <div class="radio-group">
                    <label><input type="radio" name="sex" value="Male" checked> Male</label>
                    <label><input type="radio" name="sex" value="Female"> Female</label>
                </div>
            </div>

            <div class="form-group">
                <label for="email">Email <span class="required">*</span></label>
                <input type="email" id="email" name="email" placeholder="you@example.com" required>
            </div>

            <div class="form-group">
                <label for="address">Address</label>
                <textarea id="address" name="address" rows="3" placeholder="House No., Street, City"></textarea>
            </div>

            <div class="form-group">
                <label for="department">College Department</label>
                <select id="department" name="department">
                    <option value="">-- Select Department --</option>
                    <option value="College of Computer Studies">College of Computer Studies</option>
                    <option value="College of Engineering and Architecture">College of Engineering and Architecture</option>
                    <option value="College of Business and Accountancy">College of Business and Accountancy</option>
                    <option value="College of Nursing">College of Nursing</option>
                    <option value="College of Education">College of Education</option>
                    <option value="College of Arts and Sciences">College of Arts and Sciences</option>
                </select>
            </div>

            <div class="form-group">
                <label for="program">Program</label>
                <input type="text" id="program" name="program" placeholder="e.g. BS Information Technology">
            </div>

            <div class="form-group">
                <label for="mobile">Mobile Number</label>
                <input type="text" id="mobile" name="mobile" placeholder="09XXXXXXXXX" pattern="[0-9]{11}" title="Enter an 11-digit mobile number">
            </div>

            <div class="form-actions">
                <button type="reset" class="btn btn-reset">Reset</button>
                <button type="submit" class="btn btn-submit">Submit</button>
            </div>

        </form>
    </div>

</body>
</html>
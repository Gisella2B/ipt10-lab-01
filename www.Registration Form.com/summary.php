<?php
/**
 * summary.php
 * IPT10 - Integrative Programming and Technologies
 * Summary Page
 */

$name  = isset($_POST['name'])  ? trim($_POST['name'])  : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';

if ($name === '' || $email === '') {
    header('Location: register.php?error=missing_fields');
    exit();
}

$dob        = isset($_POST['dob'])        ? htmlspecialchars($_POST['dob'])        : 'N/A';
$sex        = isset($_POST['sex'])        ? htmlspecialchars($_POST['sex'])        : 'N/A';
$address    = isset($_POST['address'])    ? htmlspecialchars($_POST['address'])    : 'N/A';
$department = isset($_POST['department']) ? htmlspecialchars($_POST['department']) : 'N/A';
$program    = isset($_POST['program'])    ? htmlspecialchars($_POST['program'])    : 'N/A';
$mobile     = isset($_POST['mobile'])     ? htmlspecialchars($_POST['mobile'])     : 'N/A';

$nameSafe  = htmlspecialchars($name);
$emailSafe = htmlspecialchars($email);

if ($sex === 'Male') {
    $nameColor = '#3b82f6';
} elseif ($sex === 'Female') {
    $nameColor = '#ef4444';
} else {
    $nameColor = '#9ca3af';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>IPT10 - Registration Summary</title>
    <link rel="icon" href="images/logo.png">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">
        <h1>Registration Summary</h1>

        <table class="summary-table">
            <tr>
                <th>Name</th>
                <td style="background-color: <?php echo $nameColor; ?>; color: #ffffff; font-weight: bold;">
                    <?php echo $nameSafe; ?>
                </td>
            </tr>
            <tr>
                <th>Date of Birth</th>
                <td><?php echo $dob; ?></td>
            </tr>
            <tr>
                <th>Sex</th>
                <td><?php echo $sex; ?></td>
            </tr>
            <tr>
                <th>Email</th>
                <td><?php echo $emailSafe; ?></td>
            </tr>
            <tr>
                <th>Address</th>
                <td><?php echo $address; ?></td>
            </tr>
            <tr>
                <th>College Department</th>
                <td><?php echo $department; ?></td>
            </tr>
            <tr>
                <th>Program</th>
                <td><?php echo $program; ?></td>
            </tr>
            <tr>
                <th>Mobile Number</th>
                <td><?php echo $mobile; ?></td>
            </tr>
        </table>

        <div class="form-actions">
            <a href="register.php" class="btn btn-submit" style="text-decoration:none; display:inline-block;">Back to Registration Form</a>
        </div>
    </div>

</body>
</html>
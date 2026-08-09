<?php
session_start();
$_SESSION['role'] = 'Duty Nurse';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Duty Nurse') {
    die("Access Denied");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Newborn CSV Upload</title>
</head>
<body>
    <h2>Newborn CSV Upload Portal</h2>
    <form action="validator.php" method="POST" enctype="multipart/form-data">
        <label for="nurse_name">Nurse's Name:</label><br>
        <input type="text" id="nurse_name" name="nurse_name"
               pattern="[A-Za-z\s]{3,40}" title="Letters and spaces only, 3 to 40 characters" required><br><br>

        <label for="nurse_phone">Phone Number:</label><br>
        <input type="text" id="nurse_phone" name="nurse_phone"
               pattern="(98|97|96)[0-9]{8}" title="10-digit mobile number starting with 98, 97, or 96" required><br><br>

        <label for="csv_file">Newborn CSV File:</label><br>
        <input type="file" id="csv_file" name="csv_file" accept=".csv" required><br><br>

        <button type="submit">Upload</button>
    </form>
</body>
</html>
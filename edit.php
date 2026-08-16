<?php

// Database connection details
$host = "localhost";
$username = "root";
$password = "";
$database = "hospital_registry";

// Connect to database
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check whether ID is provided
if (!isset($_GET['id'])) {
    die("Invalid Baby ID.");
}

$baby_id = (int) $_GET['id'];

// Fetch selected newborn record
$stmt = $conn->prepare("SELECT * FROM newborns WHERE baby_id = ?");
$stmt->bind_param("i", $baby_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Newborn record not found.");
}

$row = $result->fetch_assoc();

// Update record when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $baby_name = $_POST['baby_name'];
    $gender = $_POST['gender'];
    $birth_weight = $_POST['birth_weight'];
    $ward_number = $_POST['ward_number'];
    $admission_date = $_POST['admission_date'];

    $update = $conn->prepare(
        "UPDATE newborns
         SET baby_name = ?, gender = ?, birth_weight = ?,
             ward_number = ?, admission_date = ?
         WHERE baby_id = ?"
    );

    $update->bind_param(
        "ssdssi",
        $baby_name,
        $gender,
        $birth_weight,
        $ward_number,
        $admission_date,
        $baby_id
    );

    if ($update->execute()) {
        header("Location: view.php");
        exit();
    } else {
        echo "Error updating record: " . $conn->error;
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Newborn</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }

        form {
            width: 400px;
            margin: 40px auto;
            padding: 25px;
            background-color: white;
            border-radius: 8px;
        }

        h2 {
            text-align: center;
        }

        label {
            display: block;
            margin-top: 12px;
        }

        input,
        select {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 10px;
            margin-top: 20px;
            background-color: #2196F3;
            color: white;
            border: none;
            cursor: pointer;
        }
    </style>
</head>

<body>

<form method="POST">

    <h2>Edit Newborn</h2>

    <label>Baby Name:</label>
    <input type="text"
           name="baby_name"
           value="<?php echo htmlspecialchars($row['baby_name']); ?>"
           required>

    <label>Gender:</label>
    <select name="gender" required>
        <option value="M" <?php if ($row['gender'] == 'M') echo 'selected'; ?>>
            Male
        </option>

        <option value="F" <?php if ($row['gender'] == 'F') echo 'selected'; ?>>
            Female
        </option>
    </select>

    <label>Birth Weight:</label>
    <input type="number"
           name="birth_weight"
           step="0.01"
           value="<?php echo htmlspecialchars($row['birth_weight']); ?>"
           required>

    <label>Ward Number:</label>
    <input type="text"
           name="ward_number"
           value="<?php echo htmlspecialchars($row['ward_number']); ?>"
           required>

    <label>Admission Date:</label>
    <input type="date"
           name="admission_date"
           value="<?php echo htmlspecialchars($row['admission_date']); ?>"
           required>

    <button type="submit">Update Record</button>

</form>

</body>
</html>

<?php
$conn->close();
?>
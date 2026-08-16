<?php

// Database connection details
$host = "localhost";
$username = "root";
$password = "";
$database = "hospital_registry";

// Connect to MySQL database
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch active records sorted by baby name
$sql = "SELECT * FROM newborns ORDER BY baby_name ASC";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Newborn Directory</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }

        h2 {
            text-align: center;
            margin-top: 30px;
        }

        table {
            width: 90%;
            margin: 30px auto;
            border-collapse: collapse;
            background-color: white;
        }

        th,
        td {
            border: 1px solid #333;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #333;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        a {
            text-decoration: none;
            padding: 6px 10px;
            margin: 2px;
            border-radius: 4px;
        }

        .edit {
            background-color: #2196F3;
            color: white;
        }

        .delete {
            background-color: #f44336;
            color: white;
        }
    </style>

</head>

<body>

    <h2>Newborn Directory</h2>

    <table>

        <tr>
            <th>Baby ID</th>
            <th>Baby Name</th>
            <th>Gender</th>
            <th>Birth Weight</th>
            <th>Ward Number</th>
            <th>Admission Date</th>
            <th>Action</th>
        </tr>

        <?php

        if ($result->num_rows > 0) {

            while ($row = $result->fetch_assoc()) {

                ?>

                <tr>

                    <td>
                        <?php echo htmlspecialchars($row['baby_id']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['baby_name']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['gender']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['birth_weight']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['ward_number']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['admission_date']); ?>
                    </td>

                    <td>

                        <a class="edit" href="edit.php?id=<?php echo $row['baby_id']; ?>">
                            Edit
                        </a>

                        <a class="delete" href="delete.php?id=<?php echo $row['baby_id']; ?>"
                            onclick="return confirm('Are you sure you want to delete this record?');">
                            Delete
                        </a>

                    </td>

                </tr>

                <?php

            }

        } else {

            echo "<tr><td colspan='7'>No newborn records found.</td></tr>";

        }

        ?>

    </table>

</body>

</html>

<?php
$conn->close();
?>
<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);


// Multidimensional associative array
$registry = [
    "Emma" => [
        "ward" => 2,
        "weight" => 3.2,
        "birth_time" => strtotime("2026-08-01 08:30 AM")
    ],

    "Liam" => [
        "ward" => 1,
        "weight" => 2.9,
        "birth_time" => strtotime("2026-08-02 10:15 AM")
    ],

    "Olivia" => [
        "ward" => 3,
        "weight" => 3.5,
        "birth_time" => strtotime("2026-08-01 06:45 PM")
    ],

    "Noah" => [
        "ward" => 2,
        "weight" => 3.1,
        "birth_time" => strtotime("2026-08-02 02:20 PM")
    ]
];

// Sort alphabetically by baby name
ksort($registry);

// Calculate average weight
$totalWeight = 0;
$count = count($registry);

foreach ($registry as $baby => $details) {
    $totalWeight += $details["weight"];
}

$averageWeight = $totalWeight / $count;

?>

<!DOCTYPE html>
<html>

<head>
    <title>Hospital Newborn Registry</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }

        table {
            border-collapse: collapse;
            width: 70%;
        }

        th,
        td {
            border: 1px solid black;
            padding: 10px;
            text-align: center;
        }

        th {
            background: #4CAF50;
            color: white;
        }

        h2 {
            color: #333;
        }
    </style>
</head>

<body>

    <h2>Hospital Newborn Registry</h2>

    <table>
        <tr>
            <th>Baby Name</th>
            <th>Ward</th>
            <th>Weight (kg)</th>
            <th>Birth Time</th>
        </tr>

        <?php foreach ($registry as $baby => $details) { ?>

            <tr>
                <td>
                    <?php echo $baby; ?>
                </td>
                <td>
                    <?php echo $details["ward"]; ?>
                </td>
                <td>
                    <?php echo $details["weight"]; ?>
                </td>
                <td>
                    <?php
                    echo date("F d, Y, h:i A", $details["birth_time"]);
                    ?>
                </td>
            </tr>

        <?php } ?>

    </table>

    <h3>Average Weight:
        <?php echo number_format($averageWeight, 2); ?> kg
    </h3>

</body>

</html>
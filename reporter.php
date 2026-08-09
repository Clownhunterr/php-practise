<?php
$csvPath = __DIR__ . '/uploads/newborns.csv';

if (!file_exists($csvPath)) {
    die("Error: newborns.csv not found.");
}
$handle = fopen($csvPath, 'r');
if ($handle === false) {
    die("Error: Unable to open newborns.csv.");
}

$totalCount = 0;
$totalWeight = 0;
$rows = [];

while (($data = fgetcsv($handle)) !== false) {
    $name = $data[0] ?? '';
    $ward = $data[1] ?? '';
    $weight = isset($data[2]) ? (float) $data[2] : 0;

    $rows[] = [$name, $ward, $weight];
    $totalCount++;
    $totalWeight += $weight;
}
fclose($handle);

$averageWeight = $totalCount > 0 ? $totalWeight / $totalCount : 0;

$tableRows = '';
foreach ($rows as $row) {
    $tableRows .= "<tr>
        <td>" . htmlspecialchars($row[0]) . "</td>
        <td>" . htmlspecialchars($row[1]) . "</td>
        <td>" . htmlspecialchars($row[2]) . "</td>
    </tr>";
}

$emailBody = "
<html>
<head>
<style>
table { border-collapse: collapse; width: 100%; }
th, td { border: 1px solid #999; padding: 8px; text-align: left; }
th { background-color: #f2f2f2; }
.summary { margin-top: 20px; padding: 10px; background-color: #eef; border: 1px solid #99c; }
</style>
</head>
<body>
<h2>Newborn Daily Summary</h2>
<table>
<tr><th>Baby Name</th><th>Ward</th><th>Weight (kg)</th></tr>
$tableRows
</table>
<div class='summary'>
<strong>Total Newborns:</strong> $totalCount<br>
<strong>Average Weight:</strong> " . number_format($averageWeight, 2) . " kg
</div>
</body>
</html>
";

$to = "supervisor@example.com";
$subject = "Daily Newborn Summary Report";

$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-Type: text/html; charset=UTF-8" . "\r\n";
$headers .= "From: reporter@hospital.local" . "\r\n";

if (mail($to, $subject, $emailBody, $headers)) {
    echo "Success: Report sent to supervisor.";
} else {
    echo "Error: Failed to send report.";
}
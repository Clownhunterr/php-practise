<?php
$nurseName  = $_POST['nurse_name']  ?? '';
$nursePhone = $_POST['nurse_phone'] ?? '';
$file       = $_FILES['csv_file']   ?? null;

if (!preg_match('/^[a-zA-Z\s]{3,50}$/', $nurseName)) {
    die("Error: Invalid nurse name.");
}
if (!preg_match('/^[0-9]{10}$/', $nursePhone)) {
    die("Error: Invalid phone number. Must be 10 digits.");
}
if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
    die("Error: File upload failed.");
}

$maxSize = 1 * 1024 * 1024;
if ($file['size'] > $maxSize) {
    die("Error: File exceeds the 1MB size limit.");
}

$fileName  = $file['name'];
$fileTmp   = $file['tmp_name'];
$extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
if ($extension !== 'csv') {
    die("Error: Only .csv files are allowed.");
}

$finfo    = finfo_open(FILEINFO_MIME_TYPE);
$mimeType = finfo_file($finfo, $fileTmp);
finfo_close($finfo);

$allowedMimeTypes = ['text/csv', 'text/plain'];
if (!in_array($mimeType, $allowedMimeTypes)) {
    die("Error: Invalid file MIME type ($mimeType).");
}

$uploadDir = __DIR__ . '/uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}
$destination = $uploadDir . 'newborns.csv';

if (move_uploaded_file($fileTmp, $destination)) {
    echo "Success: File validated and saved as newborns.csv";
} else {
    die("Error: Failed to save the file.");
}
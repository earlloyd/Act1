<?php
// view.php
// Open files inline in browser where possible by sending inline Content-Disposition.
if (!isset($_GET['file']) || empty($_GET['file'])) {
    http_response_code(400);
    echo 'File not specified.';
    exit;
}

$filename = basename($_GET['file']); // avoid path traversal
$uploadDir = __DIR__ . '/uploads/';
$filepath = $uploadDir . $filename;

if (!file_exists($filepath) || !is_file($filepath)) {
    http_response_code(404);
    echo 'File not found.';
    exit;
}

// Determine MIME type
$mimeType = mime_content_type($filepath);
if (!$mimeType) {
    $ext = strtolower(pathinfo($filepath, PATHINFO_EXTENSION));
    $types = [
        'pdf' => 'application/pdf',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'gif' => 'image/gif',
        'txt' => 'text/plain',
        'html' => 'text/html',
        'csv' => 'text/csv',
        'mp3' => 'audio/mpeg',
        'mp4' => 'video/mp4',
        'doc' => 'application/msword',
        'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'xls' => 'application/vnd.ms-excel',
        'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'ppt' => 'application/vnd.ms-powerpoint',
        'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
    ];
    $mimeType = $types[$ext] ?? 'application/octet-stream';
}

// Force inline rendering; if unsupported browser still may download.
header('Content-Type: ' . $mimeType);
header('Content-Disposition: inline; filename="' . addslashes($filename) . '"');
header('Content-Length: ' . filesize($filepath));

// Set caching headers for performance
header('Cache-Control: public, max-age=86400');
readfile($filepath);
exit;

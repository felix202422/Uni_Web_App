<?php

declare(strict_types=1);

$storageDir = dirname(__DIR__) . '/storage';
$storageFile = $storageDir . '/data.json';

header('Content-Type: application/json; charset=utf-8');

function readInput(): array
{
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';

    if (stripos($contentType, 'application/json') !== false) {
        $raw = file_get_contents('php://input');
        $decoded = $raw === false ? null : json_decode($raw, true);

        return is_array($decoded) ? $decoded : [];
    }

    return $_POST;
}

function cleanValue(array $input, string $key): string
{
    $value = $input[$key] ?? '';

    return trim(is_string($value) ? $value : '');
}

$input = readInput();

$requiredFields = [
    'full_name',
    'dob',
    'gender',
    'nationality',
    'email',
    'phone',
    'address',
    'school',
    'education_level',
    'exam_year',
    'certificate',
    'grades',
    'programme_level',
    'programme',
];

$record = [];
$errors = [];

foreach ($requiredFields as $field) {
    $record[$field] = cleanValue($input, $field);

    if ($record[$field] === '') {
        $errors[] = $field;
    }
}

if (!filter_var($record['email'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'email';
}

$examYear = filter_var(
    $record['exam_year'],
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1990, 'max_range' => 2030]]
);

if ($examYear === false) {
    $errors[] = 'exam_year';
}

if ($errors) {
    http_response_code(422);

    echo json_encode([
        'success' => false,
        'message' => 'Please complete all required fields.',
        'errors' => array_values(array_unique($errors)),
    ], JSON_UNESCAPED_SLASHES);

    exit;
}

if (!is_dir($storageDir) && !mkdir($storageDir, 0755, true) && !is_dir($storageDir)) {
    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Could not create storage directory.',
    ], JSON_UNESCAPED_SLASHES);

    exit;
}

$fp = fopen($storageFile, 'c+');

if (!$fp) {
    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Storage unavailable.',
    ], JSON_UNESCAPED_SLASHES);

    exit;
}

flock($fp, LOCK_EX);

$contents = stream_get_contents($fp);
$records = $contents !== '' && $contents !== false ? json_decode($contents, true) : [];

if (!is_array($records)) {
    $records = [];
}

$record['declaration'] = !empty($input['declaration']) ? 'yes' : 'no';
$record['id'] = 'DCU-' . strtoupper(bin2hex(random_bytes(4)));
$record['created_at'] = date('Y-m-d H:i:s');

$records[] = $record;

rewind($fp);
ftruncate($fp, 0);

$saved = fwrite(
    $fp,
    json_encode($records, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
);

fflush($fp);
flock($fp, LOCK_UN);
fclose($fp);

if ($saved === false) {
    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Save failed.',
    ], JSON_UNESCAPED_SLASHES);

    exit;
}

$isJsonRequest = stripos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') !== false;

if ($isJsonRequest) {
    echo json_encode([
        'success' => true,
        'message' => 'Information saved successfully.',
        'id' => $record['id'],
    ], JSON_UNESCAPED_SLASHES);

    exit;
}

header('Location: get_data.php?saved=1&id=' . urlencode($record['id']), true, 303);
exit;

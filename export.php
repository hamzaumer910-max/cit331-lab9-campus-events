<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/storage.php';

$events = loadEvents();
usort(
    $events,
    static fn (array $first, array $second): int =>
        strcmp((string) ($first['date'] ?? ''), (string) ($second['date'] ?? ''))
);

$filename = 'events-' . date('Y-m-d') . '.csv';
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$output = fopen('php://output', 'wb');
if ($output === false) {
    throw new RuntimeException('Unable to open the CSV output stream.');
}

if (fwrite($output, "\xEF\xBB\xBF") === false) {
    throw new RuntimeException('Unable to write the CSV byte-order mark.');
}

$headers = ['ID', 'Title', 'Category', 'Date', 'Time', 'Place', 'Seats', 'Email', 'Description', 'Poster'];
if (fputcsv($output, $headers, ',', '"', '\\') === false) {
    throw new RuntimeException('Unable to write the CSV header row.');
}

foreach ($events as $event) {
    $row = [
        $event['id'] ?? '',
        $event['title'] ?? '',
        $event['category'] ?? '',
        $event['date'] ?? '',
        $event['time'] ?? '',
        $event['location'] ?? $event['place'] ?? '',
        $event['seats'] ?? '',
        $event['email'] ?? '',
        $event['description'] ?? '',
        $event['poster'] ?? '',
    ];

    if (fputcsv($output, $row, ',', '"', '\\') === false) {
        throw new RuntimeException('Unable to write a CSV event row.');
    }
}

fclose($output);

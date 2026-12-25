<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/storage.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    header('Content-Type: text/plain; charset=utf-8');
    echo 'This endpoint accepts POST requests only.';
    exit;
}

$rawId = $_POST['id'] ?? null;
$id = is_string($rawId) || is_int($rawId)
    ? filter_var($rawId, FILTER_VALIDATE_INT)
    : false;
if (!is_int($id)) {
    redirect('events.php?msg=notfound');
}

$events = loadEvents();
$event = findEvent($events, $id);
if ($event === null) {
    redirect('events.php?msg=notfound');
}

if (!empty($event['poster'])) {
    $posterPath = __DIR__ . '/uploads/' . basename((string) $event['poster']);
    if (is_file($posterPath) && !unlink($posterPath)) {
        throw new RuntimeException('Unable to delete the event poster.');
    }
}

$remainingEvents = array_values(array_filter(
    $events,
    static fn (array $candidate): bool => (int) ($candidate['id'] ?? 0) !== $id
));

saveEvents($remainingEvents);
redirect('events.php?msg=deleted');

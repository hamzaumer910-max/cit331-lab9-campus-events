<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/storage.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

const CATEGORIES = ['Workshop', 'Talk', 'Competition', 'Social'];
$allowedWhen = ['upcoming', 'past', 'all'];

$requestedCategory = $_GET['category'] ?? '';
$category = is_string($requestedCategory)
    && in_array($requestedCategory, CATEGORIES, true)
        ? $requestedCategory
        : '';

$requestedWhen = $_GET['when'] ?? 'upcoming';
$when = is_string($requestedWhen) && in_array($requestedWhen, $allowedWhen, true)
    ? $requestedWhen
    : 'upcoming';

$events = loadEvents();
$today = (new DateTimeImmutable('today', new DateTimeZone('Asia/Karachi')))->format('Y-m-d');
$events = array_values(array_filter(
    $events,
    static function (array $event) use ($category, $when, $today): bool {
        if ($category !== '' && ($event['category'] ?? '') !== $category) {
            return false;
        }

        $eventDate = (string) ($event['date'] ?? '');
        if ($when === 'upcoming' && $eventDate < $today) {
            return false;
        }
        if ($when === 'past' && $eventDate >= $today) {
            return false;
        }

        return true;
    }
));

echo json_encode(
    ['count' => count($events), 'events' => $events],
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
);

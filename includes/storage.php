<?php
declare(strict_types=1);

const DATA_FILE = __DIR__ . '/../data/events.json';

function loadEvents(): array
{
    if (!is_file(DATA_FILE)) {
        return [];
    }

    $contents = file_get_contents(DATA_FILE);
    if ($contents === false) {
        throw new RuntimeException('Unable to read the events data file.');
    }

    if (trim($contents) === '') {
        return [];
    }

    try {
        $events = json_decode($contents, true, 512, JSON_THROW_ON_ERROR);
    } catch (JsonException) {
        return [];
    }

    if (!is_array($events) || array_values($events) !== $events) {
        return [];
    }

    return $events;
}

function saveEvents(array $events): void
{
    $json = json_encode(
        $events,
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
    );

    if (file_put_contents(DATA_FILE, $json . PHP_EOL, LOCK_EX) === false) {
        throw new RuntimeException('Unable to write the events data file.');
    }
}

function nextId(array $events): int
{
    $maxId = 0;
    foreach ($events as $event) {
        if (is_array($event) && isset($event['id']) && is_numeric($event['id'])) {
            $maxId = max($maxId, (int) $event['id']);
        }
    }

    return $maxId + 1;
}

function findEvent(array $events, int $id): ?array
{
    foreach ($events as $event) {
        if (is_array($event) && isset($event['id']) && (int) $event['id'] === $id) {
            return $event;
        }
    }

    return null;
}

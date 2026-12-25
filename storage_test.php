<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/storage.php';

$originalEvents = loadEvents();
$temporaryEvent = [
    'id' => nextId($originalEvents),
    'title' => 'Temporary Storage Test',
    'description' => 'Temporary event used to verify JSON storage.',
    'date' => date('Y-m-d', strtotime('+1 day')),
    'time' => '12:00',
    'location' => 'Test Hall',
    'category' => 'Test',
    'poster' => null,
];
$results = [...$originalEvents, $temporaryEvent];
$foundEvent = null;

try {
    saveEvents($results);
    $foundEvent = findEvent(loadEvents(), $temporaryEvent['id']);
} finally {
    saveEvents($originalEvents);
}

$testPassed = $foundEvent !== null
    && $foundEvent['title'] === $temporaryEvent['title'];
$pageTitle = 'Storage Test';
$activePage = '';
require __DIR__ . '/includes/header.php';
?>

<p class="<?= $testPassed ? 'test-success' : 'test-failure' ?>">
    <?= $testPassed ? 'PASS' : 'FAIL' ?>: temporary event <?= $testPassed ? 'was' : 'was not' ?> found after saving.
</p>

<h2>Stored events and temporary test event</h2>
<table>
    <thead>
        <tr><th>ID</th><th>Event</th><th>Category</th><th>Date</th><th>Poster</th></tr>
    </thead>
    <tbody>
        <?php foreach ($results as $event): ?>
            <tr>
                <td><?= e($event['id'] ?? '') ?></td>
                <td><?= e($event['title'] ?? '') ?></td>
                <td><?= e($event['category'] ?? '') ?></td>
                <td><?= e(isset($event['date']) ? formatDate((string) $event['date']) : '') ?></td>
                <td><?= e($event['poster'] ?? 'None') ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require __DIR__ . '/includes/footer.php'; ?>

<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/storage.php';

const CATEGORIES = ['Workshop', 'Talk', 'Competition', 'Social'];

$messages = [
    'added' => 'Event added successfully.',
    'deleted' => 'Event deleted successfully.',
    'notfound' => 'The requested event was not found.',
];

$requestedCategory = $_GET['category'] ?? '';
$category = is_string($requestedCategory)
    && in_array($requestedCategory, CATEGORIES, true)
        ? $requestedCategory
        : '';

$allowedWhen = ['upcoming', 'past', 'all'];
$requestedWhen = $_GET['when'] ?? 'upcoming';
$when = is_string($requestedWhen) && in_array($requestedWhen, $allowedWhen, true)
    ? $requestedWhen
    : 'upcoming';

$requestedMessage = $_GET['msg'] ?? '';
$message = is_string($requestedMessage) && array_key_exists($requestedMessage, $messages)
    ? $messages[$requestedMessage]
    : '';

$requestedQuery = $_GET['q'] ?? '';
$query = is_string($requestedQuery) ? trim($requestedQuery) : '';

$allEvents = loadEvents();
$today = date('Y-m-d');
$upcomingCount = count(array_filter(
    $allEvents,
    static fn (array $event): bool => (string) ($event['date'] ?? '') >= $today
));
$totalSeats = array_sum(array_column($allEvents, 'seats'));
$categoryCounts = array_count_values(array_column($allEvents, 'category'));

$filteredEvents = array_filter(
    $allEvents,
    static function (array $event) use ($category, $when, $query, $today): bool {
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

        if ($query !== '') {
            $searchableText = implode(' ', [
                (string) ($event['title'] ?? ''),
                (string) ($event['description'] ?? ''),
                (string) ($event['location'] ?? ''),
                (string) ($event['category'] ?? ''),
            ]);
            if (stripos($searchableText, $query) === false) {
                return false;
            }
        }

        return true;
    }
);

usort(
    $filteredEvents,
    static fn (array $first, array $second): int =>
        strcmp((string) ($first['date'] ?? ''), (string) ($second['date'] ?? ''))
);

$pageTitle = 'Campus Events';
$activePage = 'events.php';
require __DIR__ . '/includes/header.php';
?>

<?php if ($message !== ''): ?>
    <p class="card" role="status"><?= e($message) ?></p>
<?php endif; ?>

<section class="stats-grid" aria-label="Event statistics">
    <article class="card stat-tile">
        <h2>Total events</h2>
        <p><?= e(count($allEvents)) ?></p>
    </article>
    <article class="card stat-tile">
        <h2>Upcoming events</h2>
        <p><?= e($upcomingCount) ?></p>
    </article>
    <article class="card stat-tile">
        <h2>Total seats</h2>
        <p><?= e($totalSeats) ?></p>
    </article>
    <article class="card stat-tile">
        <h2>Events by category</h2>
        <?php if ($categoryCounts === []): ?>
            <p>No categories yet.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($categoryCounts as $categoryName => $count): ?>
                    <li><?= e($categoryName) ?>: <?= e($count) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </article>
</section>

<form class="card filter-toolbar" action="events.php" method="get">
    <label for="category">Category</label>
    <select id="category" name="category">
        <option value="">All categories</option>
        <?php foreach (CATEGORIES as $option): ?>
            <option value="<?= e($option) ?>"<?= $category === $option ? ' selected' : '' ?>><?= e($option) ?></option>
        <?php endforeach; ?>
    </select>

    <label for="when">Date</label>
    <select id="when" name="when">
        <?php foreach ($allowedWhen as $option): ?>
            <option value="<?= e($option) ?>"<?= $when === $option ? ' selected' : '' ?>><?= e(ucfirst($option)) ?></option>
        <?php endforeach; ?>
    </select>

    <label for="q">Search</label>
    <input id="q" name="q" type="search" value="<?= e($query) ?>" placeholder="Title, details, or location">
    <button type="submit">Filter events</button>
</form>

<p class="event-links">
    <a class="button" href="add.php">Add an event</a>
    <a href="events.php">Clear filters</a>
    <a href="export.php">Download CSV</a>
</p>

<div class="table-scroll">
    <table>
        <thead>
            <tr>
                <th scope="col">Event</th>
                <th scope="col">Date</th>
                <th scope="col">Time</th>
                <th scope="col">Category</th>
                <th scope="col">Location</th>
                <th scope="col">Seats</th>
                <!-- POSTER -->
                <th scope="col">Poster</th>
                <th scope="col">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($filteredEvents === []): ?>
                <tr><td colspan="8">No events match these filters.</td></tr>
            <?php else: ?>
                <?php foreach ($filteredEvents as $event): ?>
                    <tr>
                        <td>
                            <strong><?= e($event['title'] ?? '') ?></strong>
                            <br><?= e($event['description'] ?? '') ?>
                        </td>
                        <td><?= e(isset($event['date']) ? formatDate((string) $event['date']) : '') ?></td>
                        <td><?= e($event['time'] ?? '') ?></td>
                        <td><?= e($event['category'] ?? '') ?></td>
                        <td><?= e($event['location'] ?? '') ?></td>
                        <td><?= e($event['seats'] ?? 0) ?></td>
                        <td>
                            <?php if (!empty($event['poster'])): ?>
                                <img src="<?= e('uploads/' . basename((string) $event['poster'])) ?>" alt="<?= e(($event['title'] ?? 'Event') . ' poster') ?>" width="80">
                            <?php else: ?>
                                No poster
                            <?php endif; ?>
                        </td>
                        <td>
                            <form action="delete.php" method="post" onsubmit="return confirm('Delete this event?');">
                                <input type="hidden" name="id" value="<?= e($event['id'] ?? '') ?>">
                                <button class="danger" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>

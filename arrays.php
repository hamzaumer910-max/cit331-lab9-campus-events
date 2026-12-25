<?php
declare(strict_types=1);

$pageTitle = 'PHP Arrays';
$activePage = 'arrays.php';
require __DIR__ . '/includes/header.php';

$days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
$firstDay = $days[0];
$thirdDay = $days[2];

$event = [
    'title' => 'Campus Welcome Fair',
    'location' => 'Main Quad',
    'date' => '2026-09-05',
];

$events = [
    ['title' => 'Campus Welcome Fair', 'category' => 'Community', 'date' => '2026-09-05'],
    ['title' => 'Robotics Workshop', 'category' => 'Academic', 'date' => '2026-09-12'],
    ['title' => 'Spring Concert', 'category' => 'Arts', 'date' => '2026-09-19'],
];

$eventTitles = array_column($events, 'title');
$eventCount = count($events);
$categories = array_unique(array_column($events, 'category'));

$csvTags = 'music,student life,community,music';
$tags = explode(',', $csvTags);
$tagList = implode(' | ', $tags);
$uniqueTags = array_values(array_unique($tags));
$moreTags = [...$uniqueTags, 'workshops'];
$sortedTags = $moreTags;
sort($sortedTags, SORT_STRING);
?>

<p>PHP arrays store ordered lists of values and can also use named keys.</p>

<section>
    <h2>1. Indexed arrays</h2>
    <p>An indexed array uses numeric keys, starting at zero.</p>
    <p>First day: <?= e($firstDay) ?></p>
    <p>Third day: <?= e($thirdDay) ?></p>
    <ul>
        <?php foreach ($days as $day): ?>
            <li><?= e($day) ?></li>
        <?php endforeach; ?>
    </ul>
</section>

<section>
    <h2>2. Associative arrays</h2>
    <p>An associative array stores values under descriptive string keys.</p>
    <dl>
        <?php foreach ($event as $key => $value): ?>
            <dt><?= e(ucfirst($key)) ?></dt>
            <dd><?= e($key === 'date' ? formatDate($value) : $value) ?></dd>
        <?php endforeach; ?>
    </dl>
</section>

<section>
    <h2>3. Arrays of records</h2>
    <p>An array of records can represent multiple events with the same fields.</p>
    <table>
        <thead>
            <tr><th>Event</th><th>Category</th><th>Date</th></tr>
        </thead>
        <tbody>
            <?php foreach ($events as $record): ?>
                <tr>
                    <td><?= e($record['title']) ?></td>
                    <td><?= e($record['category']) ?></td>
                    <td><?= e(formatDate($record['date'])) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>

<section>
    <h2>4. Array functions</h2>
    <p>There are <?= e($eventCount) ?> events.</p>
    <p>Event titles: <?= e(implode(', ', $eventTitles)) ?></p>
    <p>Categories: <?= e(implode(', ', $categories)) ?></p>
</section>

<section>
    <h2>5. explode, implode, unique, spread, and sort</h2>
    <p><code>explode()</code> turns a comma-separated string into an array. The original tags are: <?= e($tagList) ?></p>
    <p><code>array_unique()</code> removes repeated values: <?= e(implode(' | ', $uniqueTags)) ?></p>
    <p>The spread operator adds a new tag: <?= e(implode(' | ', $moreTags)) ?></p>
    <p><code>sort()</code> orders the new list alphabetically: <?= e(implode(' | ', $sortedTags)) ?></p>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

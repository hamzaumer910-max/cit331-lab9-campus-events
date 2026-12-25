<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/storage.php';

const CATEGORIES = ['Workshop', 'Talk', 'Competition', 'Social'];
const UPLOAD_DIR = __DIR__ . "/uploads/";

$fieldNames = ['title', 'category', 'date', 'place', 'seats', 'email', 'description'];
$old = array_fill_keys($fieldNames, '');
$errors = [];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    foreach ($fieldNames as $fieldName) {
        if (array_key_exists($fieldName, $_POST) && !is_string($_POST[$fieldName])) {
            $errors[] = 'Please enter a valid value for ' . $fieldName . '.';
            continue;
        }
        $old[$fieldName] = $_POST[$fieldName] ?? '';
    }

    $title = trim($old['title']);
    $category = $old['category'];
    $dateInput = $old['date'];
    $place = trim($old['place']);
    $seatsInput = trim($old['seats']);
    $email = trim($old['email']);
    $description = trim($old['description']);

    if (mb_strlen($title) < 3 || mb_strlen($title) > 80) {
        $errors[] = 'Title must be between 3 and 80 characters.';
    }

    if (!in_array($category, CATEGORIES, true)) {
        $errors[] = 'Choose a valid category.';
    }

    $dateHasExactFormat = preg_match('/\A\d{4}-\d{2}-\d{2}\z/', $dateInput) === 1;
    $eventDate = $dateHasExactFormat
        ? DateTimeImmutable::createFromFormat('!Y-m-d', $dateInput)
        : false;
    $today = new DateTimeImmutable('today');
    if (
        $eventDate === false
        || $eventDate->format('Y-m-d') !== $dateInput
        || $eventDate < $today
    ) {
        $errors[] = 'Choose a valid date that is today or later.';
    }

    if ($place === '' || mb_strlen($place) > 60) {
        $errors[] = 'Place is required and must be no more than 60 characters.';
    }

    $seats = filter_var($seatsInput, FILTER_VALIDATE_INT);
    if ($seats === false || $seats < 1 || $seats > 500) {
        $errors[] = 'Seats must be a whole number from 1 to 500.';
    }

    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors[] = 'Enter a valid email address.';
    }

    if (mb_strlen($description) > 300) {
        $errors[] = 'Description must be no more than 300 characters.';
    }

    // UPLOAD-LOGIC

    if ($errors === []) {
        $events = loadEvents();

        // MOVE-UPLOAD

        $events[] = [
            'id' => nextId($events),
            'title' => $title,
            'category' => $category,
            'date' => $eventDate->format('Y-m-d'),
            'location' => $place,
            'seats' => $seats,
            'email' => $email,
            'description' => $description,
            'poster' => null,
        ];
        saveEvents($events);
        redirect('events.php?msg=added');
    }
}

$pageTitle = 'Add an Event';
$activePage = 'add.php';
require __DIR__ . '/includes/header.php';
?>

<form class="card" action="add.php" method="post" enctype="multipart/form-data" novalidate>
    <?php if ($errors !== []): ?>
        <div class="form-errors" role="alert">
            <p>Please correct the following:</p>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="form-field">
        <label for="title">Event title</label>
        <input id="title" name="title" type="text" minlength="3" maxlength="80" required value="<?= e($old['title']) ?>">
    </div>

    <div class="form-field">
        <label for="category">Category</label>
        <select id="category" name="category" required>
            <option value="">Choose a category</option>
            <?php foreach (CATEGORIES as $option): ?>
                <option value="<?= e($option) ?>"<?= $old['category'] === $option ? ' selected' : '' ?>><?= e($option) ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-field">
        <label for="date">Date</label>
        <input id="date" name="date" type="date" min="<?= e(date('Y-m-d')) ?>" required value="<?= e($old['date']) ?>">
    </div>

    <div class="form-field">
        <label for="place">Place</label>
        <input id="place" name="place" type="text" maxlength="60" required value="<?= e($old['place']) ?>">
    </div>

    <div class="form-field">
        <label for="seats">Available seats</label>
        <input id="seats" name="seats" type="number" min="1" max="500" required value="<?= e($old['seats']) ?>">
    </div>

    <div class="form-field">
        <label for="email">Contact email</label>
        <input id="email" name="email" type="email" required value="<?= e($old['email']) ?>">
    </div>

    <div class="form-field">
        <label for="description">Description</label>
        <textarea id="description" name="description" maxlength="300" rows="5"><?= e($old['description']) ?></textarea>
    </div>

    <!-- UPLOAD-FIELD -->

    <button type="submit">Add event</button>
</form>

<?php require __DIR__ . '/includes/footer.php'; ?>

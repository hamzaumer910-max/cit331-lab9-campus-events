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

    $poster = null;
    $uploadTmpName = null;
    $uploadExtension = null;

    if (isset($_FILES['poster'])) {
        $upload = $_FILES['poster'];
        if (!is_array($upload) || !isset($upload['error']) || !is_int($upload['error'])) {
            $errors[] = 'The poster upload is invalid.';
        } elseif ($upload['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($upload['error'] !== UPLOAD_ERR_OK) {
                $errors[] = 'The poster could not be uploaded.';
            } elseif (
                !isset($upload['size'], $upload['tmp_name'])
                || !is_int($upload['size'])
                || !is_string($upload['tmp_name'])
                || $upload['size'] > 1_000_000
            ) {
                $errors[] = 'The poster must be no larger than 1,000,000 bytes.';
            } else {
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mimeType = $finfo->file($upload['tmp_name']);
                $extensionByMimeType = [
                    'image/jpeg' => 'jpg',
                    'image/png' => 'png',
                    'image/webp' => 'webp',
                ];

                if (!is_string($mimeType) || !isset($extensionByMimeType[$mimeType])) {
                    $errors[] = 'Poster must be a JPEG, PNG, or WebP image.';
                } elseif (getimagesize($upload['tmp_name']) === false) {
                    $errors[] = 'The uploaded poster is not a valid image.';
                } else {
                    $uploadTmpName = $upload['tmp_name'];
                    $uploadExtension = $extensionByMimeType[$mimeType];
                }
            }
        }
    }

    if ($errors === []) {
        $events = loadEvents();

        if ($uploadTmpName !== null && $uploadExtension !== null) {
            $poster = bin2hex(random_bytes(8)) . '.' . $uploadExtension;
            if (!move_uploaded_file($uploadTmpName, UPLOAD_DIR . $poster)) {
                $errors[] = 'Unable to save the uploaded poster.';
                $poster = null;
            }
        }

        if ($errors === []) {
            $events[] = [
                'id' => nextId($events),
                'title' => $title,
                'category' => $category,
                'date' => $eventDate->format('Y-m-d'),
                'location' => $place,
                'seats' => $seats,
                'email' => $email,
                'description' => $description,
                'poster' => $poster,
            ];
            saveEvents($events);
            redirect('events.php?msg=added');
        }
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

    <div class="form-field">
        <label for="poster">Poster (optional)</label>
        <input id="poster" name="poster" type="file" accept="image/jpeg, image/png, image/webp">
    </div>

    <button type="submit">Add event</button>
</form>

<?php require __DIR__ . '/includes/footer.php'; ?>

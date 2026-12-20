<?php
require __DIR__ . '/connect.php';
$errors = [];

$title = '';
$description = '';
$level = '';
$weeks = '';
$imageAlt = '';

$allowedLevels = [
    '1' => 'Beginner',
    '2' => 'Intermediate',
    '3' => 'Advanced'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $level = $_POST['level'] ?? '';
    $weeks = $_POST['weeks'] ?? '';
    $imageAlt = trim($_POST['imageAlt'] ?? '');

    // Validate course title
    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Course title is required and must be under 150 characters.';
    }

    // Validate description
    if ($description === '') {
        $errors[] = 'Description is required.';
    }

    // Validate course level
    if (!array_key_exists($level, $allowedLevels)) {
        $errors[] = 'Please select a valid course level.';
    }

    // Validate duration
    $validWeeks = filter_var($weeks, FILTER_VALIDATE_INT);

    if ($validWeeks === false || $validWeeks < 1) {
        $errors[] = 'Please enter a valid number of weeks.';
    }

    // Validate image
    $maxSize = 2 * 1024 * 1024;

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    $imageFile = null;
    $imagePath = null;
    $mime = null;

    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Image upload failed.';

        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'Image must be smaller than 2 MB.';

        } else {

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);

            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG and WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    // Save uploaded image
    if (!$errors && $mime !== null) {

        if (!is_dir(__DIR__ . '/uploads')) {
            $errors[] = 'The uploads folder does not exist.';
        } else {

            $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];

            $imagePath = __DIR__ . '/uploads/' . $imageFile;

            if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
                $errors[] = 'Could not save the uploaded image.';
                $imageFile = null;
                $imagePath = null;
            }
        }
    }

    // Insert course into database
    if (!$errors) {

        try {

            $stmt = $pdo->prepare(
                'INSERT INTO Courses
                (CourseName, Description, ImageURL, ImageAlt, LevelID, DurationWeeks)
                VALUES
                (:title, :description, :image, :imageAlt, :level, :weeks)'
            );

            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'image' => $imageFile,
                'imageAlt' => $imageAlt !== '' ? $imageAlt : $title,
                'level' => (int) $level,
                'weeks' => $validWeeks
            ]);

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }

            error_log($e->getMessage());

            $errors[] = 'The course could not be saved. Please try again.';
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Course - LearnHub</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header class="site-header">

    <h1>LearnHub</h1>

    <nav>
        <a href="index.php">Home</a>
        <a href="index.php#courses">Courses</a>
    </nav>

</header>

<main>

    <section>

        <h2>Add New Course</h2>

        <?php if ($errors): ?>

            <ul class="errors">

                <?php foreach ($errors as $error): ?>

                    <li><?= htmlspecialchars($error) ?></li>

                <?php endforeach; ?>

            </ul>

        <?php endif; ?>

        <form method="post" enctype="multipart/form-data" class="course-form">

            <label for="title">Course Title</label>

            <input
                type="text"
                id="title"
                name="title"
                value="<?= htmlspecialchars($title) ?>"
                required
            >

            <label for="description">Description</label>

            <textarea
                id="description"
                name="description"
                required
            ><?= htmlspecialchars($description) ?></textarea>

            <label for="level">Course Level</label>

            <select id="level" name="level" required>

                <option value="">Select Level</option>

                <option value="1" <?= $level === '1' ? 'selected' : '' ?>>
                    Beginner
                </option>

                <option value="2" <?= $level === '2' ? 'selected' : '' ?>>
                    Intermediate
                </option>

                <option value="3" <?= $level === '3' ? 'selected' : '' ?>>
                    Advanced
                </option>

            </select>

            <label for="weeks">Duration (Weeks)</label>

            <input
                type="number"
                id="weeks"
                name="weeks"
                min="1"
                value="<?= htmlspecialchars($weeks) ?>"
                required
            >

            <label for="file">Course Image (JPG, PNG or WEBP, maximum 2 MB)</label>

            <input
                type="file"
                id="file"
                name="file"
                accept="image/jpeg,image/png,image/webp"
            >

            <label for="imageAlt">Image Description (Alt Text)</label>

            <input
                type="text"
                id="imageAlt"
                name="imageAlt"
                value="<?= htmlspecialchars($imageAlt) ?>"
                placeholder="Describe the course image"
            >

            <button type="submit" class="btn">
                Add Course
            </button>

            <a href="index.php" class="btn cancel-btn">
                Cancel
            </a>

        </form>

    </section>

</main>

<footer>
    <p>&copy; 2026 LearnHub</p>
</footer>

</body>
</html>


<?php

require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT * FROM Courses WHERE CourseID = :id'
);

$stmt->execute(['id' => $id]);

$record = $stmt->fetch();

if (!$record) {
    exit('Course not found.');
}

$title = $record['CourseTitle'];
$description = $record['CourseDescription'];
$level = $record['CourseLevel'];
$weeks = $record['CourseWeeks'];

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $level = $_POST['level'] ?? '';
    $weeks = $_POST['weeks'] ?? '';

    // Validate title
    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Course title is required.';
    }

    // Validate description
    if ($description === '') {
        $errors[] = 'Description is required.';
    }

    // Validate level
    $allowedLevels = ['Beginner', 'Intermediate', 'Advanced'];

    if (!in_array($level, $allowedLevels, true)) {
        $errors[] = 'Please select a valid level.';
    }

    // Validate weeks
    $validWeeks = filter_var($weeks, FILTER_VALIDATE_INT);

    if ($validWeeks === false || $validWeeks < 1) {
        $errors[] = 'Please enter a valid number of weeks.';
    }

    // Secure image upload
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

            $errors[] = 'The upload failed. Please try again.';

        } elseif ($file['size'] > $maxSize) {

            $errors[] = 'File is too large. Maximum 2 MB.';

        } else {

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);

            if (!isset($allowed[$mime])) {

                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;

            }
        }
    }

    // Save new image
    if (!$errors && $mime !== null) {

        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];

        $imagePath = __DIR__ . '/uploads/' . $imageFile;

        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {

            $errors[] = 'The image could not be saved.';

            $imageFile = null;
            $imagePath = null;

        }
    }

    // Update course
    if (!$errors) {

        try {

            $stmt = $pdo->prepare(
                'UPDATE Courses
                 SET CourseTitle = :title,
                     CourseDescription = :description,
                     CourseImage = COALESCE(:image, CourseImage),
                     CourseLevel = :level,
                     CourseWeeks = :weeks
                 WHERE CourseID = :id'
            );

            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'image' => $imageFile,
                'level' => $level,
                'weeks' => $validWeeks,
                'id' => $id
            ]);

            // Remove old image after successful update
            if ($imageFile !== null && !empty($record['CourseImage'])) {

                $oldPath = __DIR__ . '/uploads/'
                    . basename($record['CourseImage']);

                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }

            error_log($e->getMessage());

            $errors[] = 'The course could not be updated. Please try again.';
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course - LearnHub</title>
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

        <h2>Edit Course</h2>

        <?php if ($errors): ?>
            <ul class="errors">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data" class="course-form">

            <label for="title">Course Title</label>
            <input type="text" id="title" name="title"
                   value="<?= htmlspecialchars($title) ?>" required>

            <label for="description">Description</label>
            <textarea id="description" name="description" required><?= htmlspecialchars($description) ?></textarea>

            <label for="level">Course Level</label>

            <select id="level" name="level" required>
                <option value="Beginner" <?= $level === 'Beginner' ? 'selected' : '' ?>>Beginner</option>
                <option value="Intermediate" <?= $level === 'Intermediate' ? 'selected' : '' ?>>Intermediate</option>
                <option value="Advanced" <?= $level === 'Advanced' ? 'selected' : '' ?>>Advanced</option>
            </select>

            <label for="weeks">Duration (Weeks)</label>
            <input type="number" id="weeks" name="weeks"
                   min="1" value="<?= htmlspecialchars((string) $weeks) ?>" required>

            <?php if (!empty($record['CourseImage'])): ?>
                <p>Current image:</p>
                <img class="current-image"
                     src="uploads/<?= rawurlencode(basename($record['CourseImage'])) ?>"
                     alt="Current course image">
            <?php endif; ?>

            <label for="file">New Image (JPG, PNG or WEBP, maximum 2 MB)</label>
            <input type="file" id="file" name="file"
                   accept="image/jpeg,image/png,image/webp">

            <button type="submit" class="btn">Save Changes</button>

            <a href="index.php" class="btn cancel-btn">Cancel</a>

        </form>

    </section>

</main>

<footer>
    <p>&copy; 2026 LearnHub</p>
</footer>

</body>
</html>

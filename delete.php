
<?php
require_once 'connect.php';

$message = "";
$error = "";
$course = null;

// Get the CourseID from the URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// If the form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if (!$id) {
        $error = "Invalid course ID.";
    } else {
        try {
            // First, get the course details
            $sql = "SELECT CourseID, CourseName, ImageURL
                    FROM Courses
                    WHERE CourseID = :id";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([':id' => $id]);

            $course = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$course) {
                $error = "Course not found.";
            } else {
                // Delete the course from the database
                $deleteSql = "DELETE FROM Courses WHERE CourseID = :id";

                $deleteStmt = $pdo->prepare($deleteSql);
                $deleteStmt->execute([':id' => $id]);

                // Delete the uploaded image, if it is stored locally
                if (!empty($course['ImageURL'])) {
                    $imagePath = $course['ImageURL'];

                    // Only delete files inside the uploads folder
                    if (
                        strpos($imagePath, 'uploads/') === 0 &&
                        basename($imagePath) === $imagePath ||
                        strpos($imagePath, 'uploads/') === 0
                    ) {
                        $fileName = basename($imagePath);
                        $fullPath = __DIR__ . '/uploads/' . $fileName;

                        if (is_file($fullPath)) {
                            unlink($fullPath);
                        }
                    }
                }

                $message = "Course deleted successfully!";
                $course = null;
            }

        } catch (PDOException $e) {
            $error = "Could not delete the course. " . $e->getMessage();
        }
    }

} else {
    // If the page is opened normally, find the course
    if (!$id) {
        $error = "Invalid course ID.";
    } else {
        try {
            $sql = "SELECT CourseID, CourseName
                    FROM Courses
                    WHERE CourseID = :id";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([':id' => $id]);

            $course = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$course) {
                $error = "Course not found.";
            }

        } catch (PDOException $e) {
            $error = "Database error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Course - LearnHub</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <main class="container">

        <h1>Delete Course</h1>

        <?php if (!empty($message)): ?>

            <p class="success-message">
                <?= htmlspecialchars($message) ?>
            </p>

            <p>
                <a href="index.php" class="btn">Back to Courses</a>
            </p>

        <?php elseif (!empty($error)): ?>

            <p class="error-message">
                <?= htmlspecialchars($error) ?>
            </p>

            <p>
                <a href="index.php" class="btn">Back to Courses</a>
            </p>

        <?php elseif ($course): ?>

            <p>
                Are you sure you want to delete this course?
            </p>

            <h2>
                <?= htmlspecialchars($course['CourseName']) ?>
            </h2>

            <form method="POST" action="delete.php">
                <input
                    type="hidden"
                    name="id"
                    value="<?= htmlspecialchars($course['CourseID']) ?>"
                >

                <button type="submit" class="btn">
                    Yes, Delete Course
                </button>

                <a href="index.php" class="btn">
                    Cancel
                </a>
            </form>

        <?php endif; ?>

    </main>

</body>
</html>

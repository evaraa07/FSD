
<?php

require_once __DIR__ . '/connect.php';

// Fetch courses from the database
$stmt = $pdo->prepare(
    'SELECT CourseID, CourseName, Description,
            ImageURL, ImageAlt, LevelID, DurationWeeks
     FROM Courses
     ORDER BY CourseID DESC'
);

$stmt->execute();
$courses = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Learning Hub</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- HEADER -->
    <header class="site-header">

        <h1>LearnHub</h1>

        <nav>
            <a href="#resources">Resources</a>
            <a href="#courses">Courses</a>
            <a href="#media">Media</a>
            <a href="#announcements">Announcements</a>
            <a href="add.php">Add Course</a>
        </nav>

    </header>


    <main>

        <!-- STUDY RESOURCES -->
        <section id="resources">

            <h2>Study Resources</h2>

            <p>Some materials I use for studying.</p>

            <div class="card-grid">

                <article class="card">

                    <img
                        src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ-58Bw8agahtCIfq-UdUkheNR_JwkW_whgasVrIEbf5ZBx78wSXUsJv7Ph&s=10"
                        alt="Programming notes">

                    <h3>Programming Notes</h3>

                    <p>Notes for HTML, CSS, JavaScript and PHP.</p>

                    <a href="#" class="btn">View Notes</a>

                </article>


                <article class="card">

                    <img
                        src="https://images.pexels.com/photos/32063096/pexels-photo-32063096.jpeg?cs=srgb&dl=pexels-martabranco-32063096.jpg&fm=jpg"
                        alt="Past papers">

                    <h3>Past Papers</h3>

                    <p>Old exam papers for practice.</p>

                    <a href="#" class="btn">Download</a>

                </article>


                <article class="card">

                    <img
                        src="https://media.istockphoto.com/id/2105091005/photo/young-student-taking-notes-while-e-learning-on-laptop-at-the-university.jpg?s=612x612&w=0&k=20&c=5AoTWNFmHm-HeQfx0FzB3LPm3MKQXgokYelEvmC_47E="
                        alt="Video tutorials">

                    <h3>Video Tutorials</h3>

                    <p>Short tutorials for difficult topics.</p>

                    <a href="#" class="btn">Watch Now</a>

                </article>

            </div>

        </section>


        <!-- COURSES FROM DATABASE -->
        <section id="courses">

            <h2>Featured Courses</h2>

            <div class="card-grid">

                <?php if (!$courses): ?>

                    <p>No records found.</p>

                <?php endif; ?>


                <?php foreach ($courses as $course): ?>

                    <article class="card">

                        <?php if (!empty($course['ImageURL'])): ?>

                            <img
                                src="<?= htmlspecialchars($course['ImageURL']) ?>"
                                alt="<?= htmlspecialchars($course['ImageAlt'] ?? '') ?>">

                        <?php endif; ?>


                        <h3>
                            <?= htmlspecialchars($course['CourseName']) ?>
                        </h3>


                        <p>
                            <?= htmlspecialchars($course['Description'] ?? '') ?>
                        </p>


                        <p>
                            Level ID:
                            <?= htmlspecialchars((string) $course['LevelID']) ?>
                        </p>


                        <p>
                            Duration:
                            <?= (int) $course['DurationWeeks'] ?>
                            weeks
                        </p>


                        <div class="course-actions">

                            <a
                                href="edit.php?id=<?= (int) $course['CourseID'] ?>"
                                class="btn">
                                Edit
                            </a>


                            <a
                                href="delete.php?id=<?= (int) $course['CourseID'] ?>"
                                class="btn">
                                Delete
                            </a>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        </section>


        <!-- MULTIMEDIA -->
        <section id="media">

            <h2>Multimedia Learning</h2>

            <h3>Featured Video</h3>

            <video controls>

                <source src="media/lesson.mp4" type="video/mp4">

                Your browser does not support video.

            </video>


            <h3>Audio Lecture</h3>

            <audio controls>

                <source src="media/lesson1.mp3" type="audio/mpeg">

                Your browser does not support audio.

            </audio>


            <figure>

                <img
                    src="https://heraldcollege.edu.np/images/homepage/faculty-sm-two-new.jpg"
                    alt="Herald College">

                <figcaption>Herald College Kathmandu</figcaption>

            </figure>

        </section>


        <!-- ANNOUNCEMENTS -->
        <section id="announcements">

            <h2>Announcements</h2>

            <p>
                <strong>Exam Schedule:</strong>
                Final exams start December 10th.
            </p>

            <p>
                <strong>Workshop:</strong>
                Submit by Friday 5 PM.
            </p>

        </section>

    </main>


    <!-- FOOTER -->
    <footer>

        <p>&copy; 2026 LearnHub</p>

        <p>Privacy Policy | Contact</p>

    </footer>

</body>

</html>

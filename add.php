<?php
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$errors = [];
$values = [
    'title' => '', 'description' => '', 'level' => '',
    'duration_weeks' => '', 'image_alt' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Validate the text fields (keeps typed values)
    [$errors, $values] = validateCourse($pdo, $_POST);

    // 2. Validate the file, and move it only if there are no errors
    [$imageFile, $imagePath] = processImageUpload($_FILES['file'] ?? null, $errors);

    // 3. Save the file NAME in the database
    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO courses (title, description, level, duration_weeks, image_path, image_alt)
                 VALUES (:title, :description, :level, :weeks, :image, :image_alt)'
            );
            $stmt->execute([
                'title'       => $values['title'],
                'description' => $values['description'],
                'level'       => $values['level'],
                'weeks'       => (int) $values['duration_weeks'],
                'image'       => $imageFile,                       // NULL when no file was chosen
                'image_alt'   => $values['image_alt'] === '' ? null : $values['image_alt'],
            ]);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            // The row failed, so do not leave an orphan file behind
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

$pageTitle = 'Add Course | BrainBridge';
$heading = 'Add Course';
require __DIR__ . '/header.php';
$buttonLabel = 'Add';
?>

<main id="main-content">
    <div class="content">
        <section>
            <h2>Add a new course</h2>
            <?php require __DIR__ . '/_form.php'; ?>
        </section>
    </div>
</main>

<?php require __DIR__ . '/footer.php'; ?>

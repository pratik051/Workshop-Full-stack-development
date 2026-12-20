<?php
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

// 1. Read and check the id from the URL
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

// 2. Load the one record
$stmt = $pdo->prepare(
    'SELECT course_id, title, description, level, duration_weeks, image_path, image_alt
     FROM courses WHERE course_id = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

// 3. Fill the form with the saved values
$errors = [];
$currentImage = $record['image_path'];   // shown as a preview in the form
$values = [
    'title'          => $record['title'],
    'description'    => $record['description'],
    'level'          => $record['level'],
    'duration_weeks' => $record['duration_weeks'],
    'image_alt'      => $record['image_alt'] ?? '',
];

// 4. On submit: validate text, validate/move the file, then UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$errors, $values] = validateCourse($pdo, $_POST, $id);
    [$imageFile, $imagePath] = processImageUpload($_FILES['file'] ?? null, $errors);

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE courses
                 SET title = :title, description = :description, level = :level,
                     duration_weeks = :weeks, image_alt = :image_alt,
                     image_path = COALESCE(:image, image_path)
                 WHERE course_id = :id'
            );
            $stmt->execute([
                'title'       => $values['title'],
                'description' => $values['description'],
                'level'       => $values['level'],
                'weeks'       => (int) $values['duration_weeks'],
                'image_alt'   => $values['image_alt'] === '' ? null : $values['image_alt'],
                'image'       => $imageFile,   // NULL keeps the current image
                'id'          => $id,
            ]);

            // New image saved, so remove the old uploaded file
            if ($imageFile !== null) {
                deleteLocalImage($record['image_path']);
            }

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

$pageTitle = 'Edit Course | BrainBridge';
$heading = 'Edit Course';
require __DIR__ . '/header.php';
$buttonLabel = 'Save changes';
?>

<main id="main-content">
    <div class="content">
        <section>
            <h2>Edit course</h2>
            <?php require __DIR__ . '/_form.php'; ?>
        </section>
    </div>
</main>

<?php require __DIR__ . '/footer.php'; ?>

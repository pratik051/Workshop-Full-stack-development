<?php
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT course_id, title, image_path FROM courses WHERE course_id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

// Only a POST request deletes. Opening the link just shows "Are you sure?"
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM courses WHERE course_id = :id');
        $del->execute(['id' => $id]);

        // Row is gone, so remove its uploaded image file too
        deleteLocalImage($record['image_path']);

        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted.';
    }
}

$pageTitle = 'Delete Course | BrainBridge';
$heading = 'Delete Course';
require __DIR__ . '/header.php';
?>

<main id="main-content">
    <div class="content">
        <section>
            <?php if ($error): ?>
                <p class="error"><?= e($error) ?></p>
            <?php endif; ?>

            <p>Are you sure you want to delete
                <strong><?= e($record['title']) ?></strong>?</p>

            <form method="post">
                <button type="submit" class="danger">Yes, delete</button>
                <a href="index.php">Cancel</a>
            </form>
        </section>
    </div>
</main>

<?php require __DIR__ . '/footer.php'; ?>

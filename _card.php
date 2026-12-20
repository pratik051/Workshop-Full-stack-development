<?php /* One course card. Needs $course; set $showActions = true for Edit/Delete. */ ?>
<article class="course-card">
    <?php if (!empty($course['image_path'])): ?>
        <img src="<?= e(imageSrc($course['image_path'])) ?>"
             alt="<?= e($course['image_alt'] ?? '') ?>">
    <?php endif; ?>

    <h3><?= e($course['title']) ?></h3>
    <p><?= e($course['description'] ?? '') ?></p>

    <span class="course-level"><?= e($course['level']) ?></span>
    <span class="course-duration"><?= e(formatDuration($course['duration_weeks'])) ?></span>

    <?php if (!empty($showActions)): ?>
        <div class="card-actions">
            <a href="edit.php?id=<?= (int) $course['course_id'] ?>">Edit</a>
            <a href="delete.php?id=<?= (int) $course['course_id'] ?>">Delete</a>
        </div>
    <?php endif; ?>
</article>

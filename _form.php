<?php
/* Shared course form for add.php and edit.php.
   Needs: $errors, $values, $buttonLabel. Optional: $currentImage (edit page) */
?>
<?php if ($errors): ?>
    <ul class="errors">
        <?php foreach ($errors as $error): ?>
            <li><?= e($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="course-form">
    <label for="title">Title</label>
    <input type="text" id="title" name="title" maxlength="120"
           value="<?= e($values['title']) ?>">

    <label for="description">Description</label>
    <textarea id="description" name="description" rows="4"><?= e($values['description']) ?></textarea>

    <label for="level">Level</label>
    <select id="level" name="level">
        <option value="">-- Choose a level --</option>
        <?php foreach (COURSE_LEVELS as $level): ?>
            <option value="<?= e($level) ?>" <?= $values['level'] === $level ? 'selected' : '' ?>>
                <?= e($level) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="duration_weeks">Duration (weeks)</label>
    <input type="number" id="duration_weeks" name="duration_weeks" min="1" max="255"
           value="<?= e($values['duration_weeks']) ?>">

    <?php if (!empty($currentImage)): ?>
        <p>Current image:</p>
        <img class="form-preview" src="<?= e(imageSrc($currentImage)) ?>" alt="">
    <?php endif; ?>

    <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
    <input type="file" id="file" name="file"
           accept="image/jpeg,image/png,image/webp">

    <label for="image_alt">Image description for screen readers (optional)</label>
    <input type="text" id="image_alt" name="image_alt" maxlength="180"
           value="<?= e($values['image_alt']) ?>">

    <button type="submit"><?= e($buttonLabel) ?></button>
    <a href="index.php">Cancel</a>
</form>

<?php

// Escape a value before printing it in HTML
function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Format a number of weeks as text: 1 week / 6 weeks
function formatDuration($weeks) {
    $weeks = (int) $weeks;
    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

// Keep only the courses at one level (rows now come from the database)
function getCoursesByLevel($courses, $level) {
    return array_filter($courses, fn($course) => $course['level'] === $level);
}

// Build the "Title (6 weeks)" lines
function getCourseSummaries($courses) {
    return array_map(
        fn($course) => $course['title'] . ' (' . formatDuration($course['duration_weeks']) . ')',
        $courses
    );
}

// Add up all course lengths
function getTotalWeeks($courses) {
    return array_sum(array_column($courses, 'duration_weeks'));
}

// image_path holds either a full https:// URL (old courses) or the
// random file name of an uploaded image saved in uploads/
function isRemoteImage($path) {
    return (bool) preg_match('#^https?://#i', (string) $path);
}

// The src to print in <img>
function imageSrc($path) {
    if (isRemoteImage($path)) {
        return (string) $path;
    }
    return 'uploads/' . rawurlencode(basename((string) $path));
}

// Delete an uploaded image from uploads/ (never touches web addresses)
function deleteLocalImage($path) {
    if (empty($path) || isRemoteImage($path)) {
        return;
    }
    $file = __DIR__ . '/uploads/' . basename((string) $path);  // basename blocks ../
    if (is_file($file)) {
        unlink($file);
    }
}

/*
 * Secure image upload (Part 2, Step 2).
 * Validates $_FILES['file'], moves it to uploads/ with a random name.
 * Adds to $errors by reference. Returns [$imageFile, $imagePath]:
 * both NULL when no file was chosen or something failed.
 */
function processImageUpload(?array $file, array &$errors): array {
    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    $imageFile = null;
    $imagePath = null;
    $mime = null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
            $errors[] = 'File is too large (maximum 2 MB).';   // PHP itself refused it
        } elseif ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            // Check the REAL type from the file contents, not the file name
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    // Only move the file when everything else is valid
    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    return [$imageFile, $imagePath];
}

// Allowed values for the level ENUM column
const COURSE_LEVELS = ['Beginner', 'Intermediate', 'Advanced'];

/*
 * Validate the course form (used by add.php and edit.php).
 * Returns [$errors, $clean]. $ignoreId lets edit.php keep its own title.
 */
function validateCourse(PDO $pdo, array $input, int $ignoreId = 0): array {
    $errors = [];
    $clean = [
        'title'          => trim($input['title'] ?? ''),
        'description'    => trim($input['description'] ?? ''),
        'level'          => trim($input['level'] ?? ''),
        'duration_weeks' => trim($input['duration_weeks'] ?? ''),
        'image_alt'      => trim($input['image_alt'] ?? ''),
    ];

    // title: required, VARCHAR(120), UNIQUE
    if ($clean['title'] === '' || mb_strlen($clean['title']) > 120) {
        $errors[] = 'Title is required and must be 120 characters or fewer.';
    } else {
        $stmt = $pdo->prepare('SELECT course_id FROM courses WHERE title = :title AND course_id <> :id');
        $stmt->execute(['title' => $clean['title'], 'id' => $ignoreId]);
        if ($stmt->fetch()) {
            $errors[] = 'A course with this title already exists.';
        }
    }

    // description: required TEXT
    if ($clean['description'] === '') {
        $errors[] = 'Description is required.';
    }

    // level: must be one of the fixed ENUM values
    if (!in_array($clean['level'], COURSE_LEVELS, true)) {
        $errors[] = 'Please choose a valid level.';
    }

    // duration_weeks: whole number 1-255 (TINYINT UNSIGNED)
    $weeks = filter_var($clean['duration_weeks'], FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 255],
    ]);
    if ($weeks === false) {
        $errors[] = 'Duration must be a whole number of weeks between 1 and 255.';
    }

    // image_alt: optional, VARCHAR(180)
    if (mb_strlen($clean['image_alt']) > 180) {
        $errors[] = 'Image description must be 180 characters or fewer.';
    }

    return [$errors, $clean];
}

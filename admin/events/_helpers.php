<?php
/**
 * Shared helpers for the events module
 */

/**
 * Generate a URL-safe slug from a title.
 * Ensures uniqueness by appending -2, -3 etc. if needed.
 */
function generate_slug($conn, $title, $excludeId = null) {
    $base = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $title), '-'));
    if ($base === '') $base = 'event';
    $slug = $base;
    $i = 1;
    while (true) {
        if ($excludeId !== null) {
            $stmt = $conn->prepare("SELECT id FROM events WHERE slug = ? AND id != ? LIMIT 1");
            $stmt->bind_param('si', $slug, $excludeId);
        } else {
            $stmt = $conn->prepare("SELECT id FROM events WHERE slug = ? LIMIT 1");
            $stmt->bind_param('s', $slug);
        }
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows === 0) {
            $stmt->close();
            return $slug;
        }
        $stmt->close();
        $i++;
        $slug = $base . '-' . $i;
    }
}

/**
 * Validate form input for create/edit.
 * Returns array of errors keyed by field name.
 */
function validate_event_input($post) {
    $errors = [];

    $title = trim($post['title'] ?? '');
    $description = trim($post['description'] ?? '');
    $start_date = trim($post['start_date'] ?? '');

    if ($title === '') {
        $errors['title'] = 'Title is required.';
    } elseif (mb_strlen($title) > 255) {
        $errors['title'] = 'Title must be 255 characters or fewer.';
    }

    if ($description === '') {
        $errors['description'] = 'Description is required.';
    }

    if ($start_date === '') {
        $errors['start_date'] = 'Start date is required.';
    } elseif (strtotime($start_date) === false) {
        $errors['start_date'] = 'Invalid start date.';
    }

    $end_date = trim($post['end_date'] ?? '');
    if ($end_date !== '' && strtotime($end_date) === false) {
        $errors['end_date'] = 'Invalid end date.';
    }

    if ($end_date !== '' && $start_date !== '' &&
        strtotime($end_date) < strtotime($start_date)) {
        $errors['end_date'] = 'End date cannot be before start date.';
    }

    $excerpt = trim($post['excerpt'] ?? '');
    if (mb_strlen($excerpt) > 500) {
        $errors['excerpt'] = 'Excerpt must be 500 characters or fewer.';
    }

    $status = $post['status'] ?? 'draft';
    if (!in_array($status, ['draft', 'published', 'archived'])) {
        $errors['status'] = 'Invalid status.';
    }

    return $errors;
}

/**
 * Handle an uploaded image for an event.
 * Returns the new image URL path, or null if no file uploaded.
 * Throws Exception on validation failure.
 */
function handle_event_image_upload($file, $existingImage = null) {
    if (empty($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        // No new upload — keep existing image (if any)
        return $existingImage;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Upload failed with error code ' . $file['error']);
    }

    $maxSize = 5 * 1024 * 1024; // 5MB
    if ($file['size'] > $maxSize) {
        throw new Exception('Image must be 5MB or smaller.');
    }

    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) {
        throw new Exception('Only JPG, PNG, GIF, and WebP images are allowed.');
    }

    // Verify it's a real image
    $imageInfo = @getimagesize($file['tmp_name']);
    if ($imageInfo === false) {
        throw new Exception('The uploaded file is not a valid image.');
    }

    // Create upload dir if missing
    $uploadDir = UPLOAD_PATH . '/events';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    // Generate unique filename
    $filename = 'event-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
    $destPath = $uploadDir . '/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destPath)) {
        throw new Exception('Failed to save the uploaded image.');
    }

    chmod($destPath, 0644);

    // Delete old image if replacing
    if (!empty($existingImage) && strpos($existingImage, '/uploads/events/') === 0) {
        $oldFile = __DIR__ . '/../../' . ltrim($existingImage, '/');
        if (is_file($oldFile)) {
            @unlink($oldFile);
        }
    }

    return UPLOAD_URL . '/events/' . $filename;
}

/**
 * Delete an event's image file (if it lives in /uploads/events/).
 */
function delete_event_image($imageUrl) {
    if (empty($imageUrl)) return;
    if (strpos($imageUrl, '/uploads/events/') !== 0) return;
    $file = __DIR__ . '/../../' . ltrim($imageUrl, '/');
    if (is_file($file)) {
        @unlink($file);
    }
}
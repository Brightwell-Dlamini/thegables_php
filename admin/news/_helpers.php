<?php
/**
 * Shared helpers for the news module
 */

function generate_news_slug($conn, $title, $excludeId = null) {
    $base = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $title), '-'));
    if ($base === '') $base = 'news';
    $slug = $base;
    $i = 1;
    while (true) {
        if ($excludeId !== null) {
            $stmt = $conn->prepare("SELECT id FROM news WHERE slug = ? AND id != ? LIMIT 1");
            $stmt->bind_param('si', $slug, $excludeId);
        } else {
            $stmt = $conn->prepare("SELECT id FROM news WHERE slug = ? LIMIT 1");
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

function validate_news_input($post) {
    $errors = [];

    $title = trim($post['title'] ?? '');
    if ($title === '') {
        $errors['title'] = 'Title is required.';
    } elseif (mb_strlen($title) > 255) {
        $errors['title'] = 'Title must be 255 characters or fewer.';
    }

    $content = trim($post['content'] ?? '');
    if ($content === '') {
        $errors['content'] = 'Content is required.';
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

function handle_news_thumbnail_upload($file, $existingThumb = null) {
    if (empty($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return $existingThumb;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Upload failed with error code ' . $file['error']);
    }

    $maxSize = 5 * 1024 * 1024;
    if ($file['size'] > $maxSize) {
        throw new Exception('Image must be 5MB or smaller.');
    }

    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) {
        throw new Exception('Only JPG, PNG, GIF, and WebP images are allowed.');
    }

    $imageInfo = @getimagesize($file['tmp_name']);
    if ($imageInfo === false) {
        throw new Exception('The uploaded file is not a valid image.');
    }

    $uploadDir = UPLOAD_PATH . '/news';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $filename = 'news-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
    $destPath = $uploadDir . '/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destPath)) {
        throw new Exception('Failed to save the uploaded image.');
    }

    chmod($destPath, 0644);

    if (!empty($existingThumb) && strpos($existingThumb, '/uploads/news/') === 0) {
        $oldFile = __DIR__ . '/../../' . ltrim($existingThumb, '/');
        if (is_file($oldFile)) {
            @unlink($oldFile);
        }
    }

    return UPLOAD_URL . '/news/' . $filename;
}

function delete_news_thumbnail($thumbUrl) {
    if (empty($thumbUrl)) return;
    if (strpos($thumbUrl, '/uploads/news/') !== 0) return;
    $file = __DIR__ . '/../../' . ltrim($thumbUrl, '/');
    if (is_file($file)) {
        @unlink($file);
    }
}
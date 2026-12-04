<?php
/**
 * Shared helpers for the team module
 */

function validate_team_input($post) {
    $errors = [];

    $name = trim($post['name'] ?? '');
    if ($name === '') {
        $errors['name'] = 'Name is required.';
    } elseif (mb_strlen($name) > 255) {
        $errors['name'] = 'Name must be 255 characters or fewer.';
    }

    $role = trim($post['role'] ?? '');
    if ($role === '') {
        $errors['role'] = 'Role is required.';
    } elseif (mb_strlen($role) > 255) {
        $errors['role'] = 'Role must be 255 characters or fewer.';
    }

    $email = trim($post['email'] ?? '');
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Email address is not valid.';
    }

    return $errors;
}

function handle_team_photo_upload($file, $existingPhoto = null) {
    if (empty($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return $existingPhoto;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Upload failed with error code ' . $file['error']);
    }

    $maxSize = 3 * 1024 * 1024;
    if ($file['size'] > $maxSize) {
        throw new Exception('Photo must be 3MB or smaller.');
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

    // Photos live in img/team/ (matching existing path)
    $photoDir = __DIR__ . '/../../img/team';
    if (!is_dir($photoDir)) {
        mkdir($photoDir, 0755, true);
    }

    $filename = 'team-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
    $destPath = $photoDir . '/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destPath)) {
        throw new Exception('Failed to save the uploaded photo.');
    }

    chmod($destPath, 0644);

    if (!empty($existingPhoto)) {
        $oldPath = $photoDir . '/' . $existingPhoto;
        if (is_file($oldPath)) {
            @unlink($oldPath);
        }
    }

    return $filename;
}

function delete_team_photo($filename) {
    if (empty($filename)) return;
    $path = __DIR__ . '/../../img/team/' . $filename;
    if (is_file($path)) {
        @unlink($path);
    }
}

function next_team_sort_order($conn) {
    $result = $conn->query("SELECT COALESCE(MAX(sort_order), 0) + 1 AS next_val FROM team_members");
    $row = $result->fetch_assoc();
    return (int)$row['next_val'];
}
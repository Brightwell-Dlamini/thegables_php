<?php
/**
 * Shared helpers for the tenants module
 */

/**
 * Validate tenant form input.
 * Returns array of errors keyed by field name.
 */
function validate_tenant_input($post) {
    $errors = [];

    $name = trim($post['tenant_name'] ?? '');
    if ($name === '') {
        $errors['tenant_name'] = 'Store name is required.';
    } elseif (mb_strlen($name) > 255) {
        $errors['tenant_name'] = 'Store name must be 255 characters or fewer.';
    }

    $category = trim($post['category'] ?? '');
    if ($category === '') {
        $errors['category'] = 'Category is required.';
    } elseif (!ctype_digit($category)) {
        $errors['category'] = 'Invalid category.';
    }

    $email = trim($post['email'] ?? '');
    if ($email !== '' && $email !== 'N/A' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Email address is not valid.';
    }

    $store = trim($post['store_number'] ?? '');
    if (mb_strlen($store) > 255) {
        $errors['store_number'] = 'Store number must be 255 characters or fewer.';
    }

    $contact = trim($post['contact'] ?? '');
    if (mb_strlen($contact) > 255) {
        $errors['contact'] = 'Contact must be 255 characters or fewer.';
    }

    return $errors;
}

/**
 * Handle a logo upload for a tenant.
 * Returns the new filename (e.g. "STORE_abc123.png"), or null if no file uploaded.
 * Throws Exception on validation failure.
 */
function handle_tenant_logo_upload($file, $existingLogo = null) {
    if (empty($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return $existingLogo;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Upload failed with error code ' . $file['error']);
    }

    $maxSize = 3 * 1024 * 1024; // 3MB
    if ($file['size'] > $maxSize) {
        throw new Exception('Logo must be 3MB or smaller.');
    }

    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) {
        throw new Exception('Only JPG, PNG, GIF, WebP, or SVG images are allowed.');
    }

    // SVG needs special handling — can't use getimagesize on SVG
    if ($ext !== 'svg') {
        $imageInfo = @getimagesize($file['tmp_name']);
        if ($imageInfo === false) {
            throw new Exception('The uploaded file is not a valid image.');
        }
    }

    // Logos live in img/logos/ (matching existing public path)
    $logoDir = __DIR__ . '/../../img/logos';
    if (!is_dir($logoDir)) {
        mkdir($logoDir, 0755, true);
    }

    // Generate a clean, safe filename
    $baseName = preg_replace('/[^a-z0-9]+/i', '', pathinfo($file['name'], PATHINFO_FILENAME));
    $baseName = strtoupper(substr($baseName, 0, 20)) ?: 'LOGO';
    $filename = $baseName . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $destPath = $logoDir . '/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destPath)) {
        throw new Exception('Failed to save the uploaded logo.');
    }

    chmod($destPath, 0644);

    // Delete old logo file if replacing
    if (!empty($existingLogo)) {
        $oldPath = $logoDir . '/' . $existingLogo;
        if (is_file($oldPath)) {
            @unlink($oldPath);
        }
    }

    return $filename;
}

/**
 * Delete a tenant's logo file (if it exists).
 */
function delete_tenant_logo($filename) {
    if (empty($filename)) return;
    $path = __DIR__ . '/../../img/logos/' . $filename;
    if (is_file($path)) {
        @unlink($path);
    }
}

/**
 * Fetch all categories for dropdowns.
 */
function get_categories($conn) {
    $categories = [];
    $result = $conn->query("SELECT id, category_name FROM categories ORDER BY category_name ASC");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $categories[] = $row;
        }
    }
    return $categories;
}
<?php
/**
 * Shared helpers for the FAQ module
 */

function validate_faq_input($post) {
    $errors = [];

    $header = trim($post['header'] ?? '');
    $content = trim($post['content'] ?? '');

    if ($header === '') {
        $errors['header'] = 'Question is required.';
    } elseif (mb_strlen($header) > 255) {
        $errors['header'] = 'Question must be 255 characters or fewer.';
    }

    if ($content === '') {
        $errors['content'] = 'Answer is required.';
    } elseif (mb_strlen($content) > 2000) {
        $errors['content'] = 'Answer must be 2000 characters or fewer.';
    }

    return $errors;
}

/**
 * Get the next available sort_order (so new FAQs appear at the bottom)
 */
function next_faq_sort_order($conn) {
    $result = $conn->query("SELECT COALESCE(MAX(sort_order), 0) + 1 AS next_val FROM faqs");
    $row = $result->fetch_assoc();
    return (int)$row['next_val'];
}
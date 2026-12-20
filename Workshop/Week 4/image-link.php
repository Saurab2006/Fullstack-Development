<?php
function readImageLink(&$errors) {
    $link = trim(is_string($_POST['image_link'] ?? null) ? $_POST['image_link'] : '');
    if ($link !== '' && (strlen($link) > 255 || !filter_var($link, FILTER_VALIDATE_URL) || !str_starts_with($link, 'https://'))) {
        $errors[] = 'Enter a valid HTTPS image link of at most 255 characters.';
    }
    return $link;
}

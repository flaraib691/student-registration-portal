<?php

function clean_input($value) {
    return htmlspecialchars(
        trim((string)$value),
        ENT_QUOTES,
        'UTF-8'
    );
}

function make_directory($path) {
    if (!is_dir($path)) {
        mkdir($path, 0755, true);
    }
}

function e($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}

function upload_file($field, $folder, $allowedMime, $maxSize = 3000000) {

    if (!isset($_FILES[$field]) ||
        $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException("File upload failed.");
    }

    if ($_FILES[$field]['size'] > $maxSize) {
        throw new RuntimeException("File must be smaller than 3 MB.");
    }

    $mime = mime_content_type($_FILES[$field]['tmp_name']);

    if (!in_array($mime, $allowedMime, true)) {
        throw new RuntimeException("Invalid file format.");
    }

    make_directory($folder);

    $extension = strtolower(
        pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION)
    );

    $filename = bin2hex(random_bytes(16)) . "." . $extension;

    $destination = $folder . "/" . $filename;

    if (!move_uploaded_file(
        $_FILES[$field]['tmp_name'],
        $destination
    )) {
        throw new RuntimeException("Unable to save file.");
    }

    return $filename;
}

?>

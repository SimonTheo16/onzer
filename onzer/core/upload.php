<?php

const COVER_TYPES = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
];

const COVER_MAX_SIZE = 2 * 1024 * 1024;

function validateCover(array $file): ?string
{
    if ($file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($file['error'] === UPLOAD_ERR_INI_SIZE || ($file['size'] ?? 0) > COVER_MAX_SIZE) {
        return 'La pochette dépasse 2 Mo.';
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return "L'envoi de la pochette a échoué.";
    }

    $mimeType = mime_content_type($file['tmp_name']);
    if (!array_key_exists($mimeType, COVER_TYPES)) {
        return 'La pochette doit être une image JPEG, PNG ou WebP.';
    }

    return null;
}

function saveCover(array $file): string
{
    $mimeType = mime_content_type($file['tmp_name']);
    $extension = COVER_TYPES[$mimeType];
    $fileName = bin2hex(random_bytes(8)) . '.' . $extension;
    $destination = __DIR__ . '/../images/pochettes/' . $fileName;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new RuntimeException('Impossible de déplacer le fichier envoyé.');
    }

    return $fileName;
}
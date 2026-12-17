<?php
declare(strict_types=1);

/** Proof photos for claims: check, save, find and delete the files. */

const PROOF_MAX_BYTES = 5 * 1024 * 1024; // 5 MB
const PROOF_TYPES = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
const PROOF_MIME = ['jpg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'];
const ITEM_PHOTO_MAX_BYTES = 5 * 1024 * 1024;
const ITEM_PHOTO_TYPES = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
const ITEM_PHOTO_MIME = ['jpg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'];

function proofDirectory(): string
{
    return dirname(__DIR__, 2) . '/storage/proofs';
}

/** Checks the uploaded file. Returns an error message, or null when the photo is fine. */
function proofUploadError(?array $file): ?string
{
    $code = $file['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($code === UPLOAD_ERR_NO_FILE) {
        return 'Attach a proof photo.';
    }
    if ($code === UPLOAD_ERR_INI_SIZE || $code === UPLOAD_ERR_FORM_SIZE || $file['size'] > PROOF_MAX_BYTES) {
        return 'The photo is too large. Choose one up to 5 MB.';
    }
    if ($code !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
        return 'The photo could not be uploaded. Please try again.';
    }
    // Look at the real file contents, not the file name the user typed.
    $info = @getimagesize($file['tmp_name']);
    if ($info === false || !isset(PROOF_TYPES[$info[2]])) {
        return 'The proof must be a JPG, PNG or WebP photo.';
    }
    return null;
}

/** Saves a checked photo under a random name and returns that name. */
function saveProofImage(array $file): string
{
    $extension = PROOF_TYPES[getimagesize($file['tmp_name'])[2]];
    $directory = proofDirectory();
    if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
        throw new RuntimeException('Cannot create the proof photo folder.');
    }
    $name = bin2hex(random_bytes(16)) . '.' . $extension;
    if (!move_uploaded_file($file['tmp_name'], $directory . '/' . $name)) {
        throw new RuntimeException('Cannot save the proof photo.');
    }
    return $name;
}

/** Full path of a saved photo, or null if the name is not valid or the file is missing. */
function proofPath(?string $name): ?string
{
    if ($name === null || !preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/', $name)) {
        return null;
    }
    $path = proofDirectory() . '/' . $name;
    return is_file($path) ? $path : null;
}

function deleteProofImage(?string $name): void
{
    $path = proofPath($name);
    if ($path !== null) {
        @unlink($path);
    }
}

function itemPhotoDirectory(): string
{
    return dirname(__DIR__, 2) . '/storage/items';
}

/** Item photos are optional; validates upload contents rather than trusting its file name. */
function itemPhotoUploadError(?array $file): ?string
{
    $code = $file['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($code === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($code === UPLOAD_ERR_INI_SIZE || $code === UPLOAD_ERR_FORM_SIZE || ($file['size'] ?? 0) > ITEM_PHOTO_MAX_BYTES) {
        return 'The item photo is too large. Choose one up to 5 MB.';
    }
    if ($code !== UPLOAD_ERR_OK || !isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        return 'The item photo could not be uploaded. Please try again.';
    }

    $info = @getimagesize($file['tmp_name']);
    if ($info === false || !isset(ITEM_PHOTO_TYPES[$info[2]])) {
        return 'The item photo must be a JPG, PNG or WebP image.';
    }
    return null;
}

function saveItemPhoto(array $file): string
{
    $info = @getimagesize($file['tmp_name']);
    if ($info === false || !isset(ITEM_PHOTO_TYPES[$info[2]])) {
        throw new RuntimeException('The uploaded item photo is not a supported image.');
    }

    $directory = itemPhotoDirectory();
    if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
        throw new RuntimeException('Cannot create the item photo folder.');
    }

    $name = bin2hex(random_bytes(16)) . '.' . ITEM_PHOTO_TYPES[$info[2]];
    if (!move_uploaded_file($file['tmp_name'], $directory . '/' . $name)) {
        throw new RuntimeException('Cannot save the item photo.');
    }
    return $name;
}

function itemPhotoPath(?string $name): ?string
{
    if ($name === null || !preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/', $name)) {
        return null;
    }
    $path = itemPhotoDirectory() . '/' . $name;
    return is_file($path) ? $path : null;
}

function deleteItemPhoto(?string $name): void
{
    $path = itemPhotoPath($name);
    if ($path !== null) {
        @unlink($path);
    }
}

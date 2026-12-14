<?php

namespace App\Support;

use Illuminate\Support\Facades\File;

/**
 * Helpers for safely handling file paths that are supplied by users and
 * later resolved against the public directory.
 *
 * Stored media values are either:
 *  - a remote URL (http/https), e.g. an ImageKit URL, or
 *  - a path relative to the public directory, e.g. "uploads/photo.jpg".
 *
 * Anything else (absolute paths, traversal segments, backslashes, null
 * bytes, other URL schemes) is rejected.
 */
class SafePath
{
    public static function isRemote(?string $path): bool
    {
        return is_string($path) && preg_match('#^https?://#i', trim($path)) === 1;
    }

    /**
     * A path is safe when it is a plain relative path and does not try to
     * escape the public directory.
     */
    public static function isSafeRelative(?string $path): bool
    {
        if (! is_string($path) || $path === '') {
            return false;
        }

        // Null bytes, backslashes and other control characters are never valid.
        if (preg_match('/[\x00-\x1F\x7F\\\\]/', $path) === 1) {
            return false;
        }

        // Absolute paths (Unix or Windows) are rejected.
        if (str_starts_with($path, '/')) {
            return false;
        }

        // Any URL scheme (http, https, php, file, ...) is not a relative path.
        if (preg_match('#^[a-zA-Z][a-zA-Z0-9+.\-]*:#', $path) === 1) {
            return false;
        }

        // Reject traversal segments. Nested ".." is never needed for media.
        foreach (explode('/', $path) as $segment) {
            if ($segment === '..') {
                return false;
            }
        }

        return true;
    }

    /**
     * Delete a media file that is stored relative to the public directory.
     *
     * The resolved real path is checked to live inside public/ before it is
     * deleted, so a malicious or legacy stored value can never delete files
     * outside of the public directory.
     */
    public static function deletePublicFile(?string $path): void
    {
        if (! is_string($path) || $path === '' || self::isRemote($path) || ! self::isSafeRelative($path)) {
            return;
        }

        $publicRoot = realpath(public_path());

        if ($publicRoot === false) {
            return;
        }

        $target = realpath(public_path($path));

        if ($target === false) {
            return;
        }

        $prefix = rtrim($publicRoot, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;

        if (! str_starts_with($target, $prefix)) {
            return;
        }

        if (is_file($target)) {
            File::delete($target);
        }
    }
}

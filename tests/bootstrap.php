<?php
/*
 * This file is part of the Shieldon Simple Cache package.
 *
 * (c) Terry L. <contact@terryl.in>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

define('BOOTSTRAP_DIR', __DIR__);

/**
 * Get the absolute path the file.
 *
 * @param string $filename File name.
 *
 * @return string The file's path.
 */
function get_tmp_file_path(string $filename, string $dir = ''): string
{
    $dir = create_tmp_directory($dir);

    return $dir . '/' . $filename;
}

/**
 * Create a writable directrory for unit testing.
 *
 * @param string $dir Directory.
 *
 * @return string The directory's path.
 */
function create_tmp_directory(string $dir = '')
{
    $dir = BOOTSTRAP_DIR . '/../tmp/' . $dir;

    if (!is_dir($dir)) {
        $originalUmask = umask(0);
        @mkdir($dir, 0777, true);
        umask($originalUmask);
    }

    return $dir;
}

/**
 * Get the host of a service. The default is the local machine; the Docker
 * Compose environment sets the variables, such as `REDIS_HOST`.
 *
 * @param string $service The service name.
 *
 * @return string
 */
function get_service_host(string $service): string
{
    return getenv(strtoupper($service) . '_HOST') ?: '127.0.0.1';
}

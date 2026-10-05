<?php

/**
 * @package     Localzet cli-project
 * @link        https://github.com/localzet/cli-project
 * @author      Ivan Zorin <creator@localzet.com>
 * @copyright   Copyright (c) 2026 Localzet Group (Localzet contributions)
 * @license     https://www.gnu.org/licenses/agpl-3.0 GNU Affero General Public License v3.0
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the GNU Affero General Public License as published by the
 * Free Software Foundation, either version 3, or any later version.
 * This program is distributed without any warranty; see the license.
 * A copy is available at <https://www.gnu.org/licenses/>.
 * Questions: <creator@localzet.com>.
 *
 * Original copyright and license notices below remain applicable.
 */


return [
    // Для PHAR
    'input_dir' => dirname(__DIR__),
    'output_dir' => __DIR__ . DIRECTORY_SEPARATOR . 'dist',

    'exclude_pattern' => '#^(?!.*(composer.json|/.github/|/.idea/|/.git/|/.setting/|/vendor-bin/|/dist/))(.*)$#',
    'exclude_files' => ['.env', 'LICENSE', 'composer.json', 'composer.lock'],
    'exclude_commands' => ['BuildCommand'],

    'phar_stub' => 'master',

    'signature_algorithm' => Phar::SHA256, // Phar::MD5, Phar::SHA1, Phar::SHA256, Phar::SHA512, Phar::OPENSSL.
    'private_key_file' => '', // Для Phar::OPENSSL

    // Для бинарной сборки:
    'php_version' => 8.2,
    'custom_ini' => '
        memory_limit = 256M
        ',

    'bin_filename' => 'localzet',
];
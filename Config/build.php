<?php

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
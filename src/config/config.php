<?php

define('BASE_URL', rtrim(str_replace('\\', '/', substr(realpath(__DIR__ . '/../..'), strlen(realpath($_SERVER['DOCUMENT_ROOT'])))), '/') . '/');

$config = [
    'app_name' => 'لانسرلايفي',
    'app_lang' => 'ar',
    'app_dir' => 'rtl',
    'app_base_url' => '/lancerlify/',
];

<?php
$localConfig = [];

$localConfigFile = __DIR__ . '/local.php';

if (file_exists($localConfigFile)) {
    $localConfig = require $localConfigFile;
}

define(
    'SUPABASE_URL',
    rtrim(getenv('SUPABASE_URL') ?: ($localConfig['SUPABASE_URL'] ?? ''), '/')
);

define(
    'SUPABASE_KEY',
    getenv('SUPABASE_KEY') ?: ($localConfig['SUPABASE_KEY'] ?? '')
);

define(
    'SUPABASE_TABLE',
    SUPABASE_URL . '/rest/v1/pendaftaran_umkm'
);

if (SUPABASE_URL === '' || SUPABASE_KEY === '') {
    throw new RuntimeException('Konfigurasi Supabase belum diatur.');
}
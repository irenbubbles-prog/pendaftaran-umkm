
<?php

$url = getenv('SUPABASE_URL');
$key = getenv('SUPABASE_KEY');

$missing = [];

if ($url === false || trim($url) === '') {
    $missing[] = 'SUPABASE_URL';
}

if ($key === false || trim($key) === '') {
    $missing[] = 'SUPABASE_KEY';
}

if (!empty($missing)) {
    throw new RuntimeException(
        'Variabel belum terbaca: ' . implode(', ', $missing)
    );
}

define('SUPABASE_URL', rtrim($url, '/'));
define('SUPABASE_KEY', $key);

define(
    'SUPABASE_TABLE',
    SUPABASE_URL . '/rest/v1/pendaftaran_umkm'
);

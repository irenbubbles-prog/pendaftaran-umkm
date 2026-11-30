
<?php

// Mengambil URL dan API Key dari Vercel
define('SUPABASE_URL', rtrim(getenv('https://vhhsiwqwxygttdhyoibk.supabase.co') ?: '', '/'));
define('SUPABASE_KEY', getenv('sb_publishable_OKBKO2c1suwFXUDyyrqq-Q_9Sorl7qV') ?: '');

// Alamat tabel Supabase
define(
    'SUPABASE_TABLE',
    SUPABASE_URL . '/rest/v1/pendaftaran_umkm'
);

// Memeriksa konfigurasi
if (SUPABASE_URL === '' || SUPABASE_KEY === '') {
    throw new RuntimeException('Konfigurasi Supabase belum diatur.');
}

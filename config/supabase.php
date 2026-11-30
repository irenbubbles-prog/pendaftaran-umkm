
<?php

// Mengambil konfigurasi dari Environment Variables
define('SUPABASE_URL', rtrim(getenv('https://vhhsiwqwxygttdhyoibk.supabase.co') ?: '', '/'));
define('SUPABASE_KEY', getenv('sb_publishable_OKBKO2c1suwFXUDyyrqq-Q_9Sorl7qV') ?: '');

define('SUPABASE_TABLE', SUPABASE_URL . '/rest/v1/pendaftaran_umkm');

// Memastikan konfigurasi tersedia
if (SUPABASE_URL === '' || SUPABASE_KEY === '') {
    throw new RuntimeException('Konfigurasi Supabase belum diatur.');
}

<?php
define('SUPABASE_URL', rtrim(getenv('SUPABASE_URL') ?: '', '/'));
define('SUPABASE_KEY', getenv('SUPABASE_KEY') ?: '');

define(
    'SUPABASE_TABLE',
    SUPABASE_URL . '/rest/v1/pendaftaran_umkm'
);

if (SUPABASE_URL === '' || SUPABASE_KEY === '') {
    throw new RuntimeException('Konfigurasi Supabase belum diatur.');
}
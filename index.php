
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran UMKM | Supporter Repreneur</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <!-- HEADER -->
    <header class="header">
        <div class="container">
            <div class="logo">
                <img src="assets/logo-supporter.jpeg" alt="Logo Supporter Repreneur" class="site-logo">
                <span>SUPPORTER <strong>REPRENEUR</strong></span>
            </div>
        </div>
    </header>

    <!-- BANNER -->
    <section class="hero">
        <div class="hero-content">
            <span class="hero-label">PENDATAAN USAHA MIKRO, KECIL, DAN MENENGAH</span>
            <h1>Daftarkan Usahamu,<br>
                <span>Kembangkan Potensimu!</span>
            </h1>
            <p>
                Mari bergabung bersama pelaku UMKM Indonesia.
                Daftarkan usaha Anda untuk mendapatkan kesempatan
                pengembangan dan pendampingan usaha.
            </p>
            <a href="#formulir" class="hero-button">Daftar Sekarang</a>
        </div>
    </section>

    <!-- FORMULIR -->
    <main class="container form-section" id="formulir">
        <div class="section-heading">
            <span class="section-label">FORMULIR PENDAFTARAN</span>
            <h2>Data Pendaftaran UMKM</h2>
            <p>Silakan lengkapi data berikut dengan benar.</p>
        </div>

        <form action="submit.php" method="POST">

            <div class="form-group">
                <label for="nama_pemilik">Nama Pemilik Usaha *</label>
                <input type="text" id="nama_pemilik"
                    name="nama_pemilik"
                    placeholder="Masukkan nama lengkap"
                    required>
            </div>

            <div class="form-group">
                <label for="nama_usaha">Nama Usaha *</label>
                <input type="text" id="nama_usaha"
                    name="nama_usaha"
                    placeholder="Masukkan nama usaha"
                    required>
            </div>

            <div class="form-group">
                <label for="whatsapp">Nomor WhatsApp *</label>
                <input type="tel" id="whatsapp"
                    name="whatsapp"
                    placeholder="Contoh: 081234567890"
                    pattern="[0-9]{10,15}"
                    maxlength="15"
                    inputmode="numeric"
                    title="Masukkan 10 sampai 15 digit angka"
                    required>
            </div>

            <div class="form-group">
                <label for="alamat">Alamat Usaha *</label>
                <textarea id="alamat" name="alamat"
                    placeholder="Masukkan alamat lengkap usaha"
                    required></textarea>
            </div>

            <div class="form-group">
                <label for="jenis_usaha">Jenis Usaha *</label>
                <select id="jenis_usaha" name="jenis_usaha" required>
                    <option value="">Pilih jenis usaha</option>
                    <option value="Kuliner">Kuliner</option>
                    <option value="Fashion">Fashion</option>
                    <option value="Kerajinan">Kerajinan</option>
                    <option value="Jasa">Jasa</option>
                    <option value="Perdagangan">Perdagangan</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>

            <div class="form-group">
                <label>Apakah usaha Anda sudah memiliki domain?</label>
                <div class="radio-group">
                    <label>
                        <input type="radio" name="memiliki_domain"
                            value="Ya" required>
                        Ya
                    </label>
                    <label>
                        <input type="radio" name="memiliki_domain"
                            value="Tidak">
                        Tidak
                    </label>
                </div>
            </div>

            <div class="form-group" id="domain-group" hidden>
                <label for="domain">Nama Domain</label>
                <input type="text" id="domain" name="domain"
                    placeholder="Contoh: www.namausaha.com"
                    disabled>
            </div>

            <button type="submit" class="submit-button">
                Kirim Pendaftaran
            </button>

        </form>
    </main>

    <!-- FOOTER -->
    <footer class="footer">
        <p>&copy; 2026 Pendaftaran UMKM Indonesia. Semua Hak Dilindungi.</p>
    </footer>

    <script>
        const pilihanDomain = document.querySelectorAll(
            'input[name="memiliki_domain"]'
        );

        const domainGroup = document.getElementById('domain-group');
        const domainInput = document.getElementById('domain');

        pilihanDomain.forEach((pilihan) => {
            pilihan.addEventListener('change', function () {
                const tampilkan = this.value === 'Ya';

                domainGroup.hidden = !tampilkan;
                domainInput.disabled = !tampilkan;
                domainInput.required = tampilkan;

                if (!tampilkan) {
                    domainInput.value = '';
                }
            });
        });
    </script>

</body>
</html>

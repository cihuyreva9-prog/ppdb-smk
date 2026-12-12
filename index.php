<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

$stats = ['total' => 0, 'rpl' => 0, 'tkj' => 0];
try {
    $db = connectDatabase();
    $result = $db->query("SELECT
        COUNT(*) AS total,
        SUM(jurusan = 'RPL') AS rpl,
        SUM(jurusan = 'TKJ') AS tkj
        FROM pendaftaran");
    if ($result) {
        $row = $result->fetch_assoc();
        $stats = [
            'total' => (int)($row['total'] ?? 0),
            'rpl' => (int)($row['rpl'] ?? 0),
            'tkj' => (int)($row['tkj'] ?? 0),
        ];
    }
    $db->close();
} catch (Throwable $e) {
    // The page remains usable and will show the MySQL setup state in the UI.
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#174ea6">
    <title>PPDB SMK PGRI 2 Ponorogo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header class="navbar" id="top">
        <div class="nav-wrap">
            <a class="brand" href="#top" aria-label="Beranda PPDB">
                <span class="brand-mark" aria-hidden="true">
                    <img src="assets/img/logo-smk-pgri-2.png" alt="Logo SMK PGRI 2 Ponorogo">
                </span>
                <span>
                    <strong>PPDB SMK PGRI 2</strong>
                    <small>Ponorogo</small>
                </span>
            </a>
            <nav class="nav-links" id="navLinks" aria-label="Navigasi utama">
                <a class="active" href="#beranda">Beranda</a>
                <a href="#profil">Profil</a>
                <a href="#jurusan">Jurusan</a>
                <a href="#pendaftaran">Pendaftaran</a>
            </nav>
            <a class="nav-cta" href="#pendaftaran">Daftar Sekarang <span>&rarr;</span></a>
            <button class="menu-btn" id="menuBtn" type="button" aria-label="Buka menu" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
        </div>
    </header>

    <main>
        <section class="hero" id="beranda">
            <div class="hero-grid">
                <div class="hero-copy">
                    <div class="eyebrow"><span></span> Penerimaan Peserta Didik Baru 2026/2027</div>
                    <h1>Masa Depanmu<br><em>Dimulai</em> dari Sini.</h1>
                    <p>Bergabunglah dengan sekolah vokasi unggulan yang membekali siswa dengan kompetensi, karakter, dan pengalaman kerja nyata.</p>
                    <div class="hero-actions">
                        <a class="btn-primary" href="#pendaftaran">Daftar Sekarang <span>&rarr;</span></a>
                        <a class="btn-secondary" href="#profil">Pelajari Sekolah <span>&darr;</span></a>
                    </div>
                    <div class="trust-row">
                        <div class="avatars"><span>AR</span><span>DN</span><span>RK</span></div>
                        <div><strong>Terpercaya</strong><small>oleh calon siswa dan orang tua</small></div>
                    </div>
                </div>
                <div class="hero-visual" aria-label="Ilustrasi siswa SMK">
                    <div class="visual-card">
                        <img src="https://images.unsplash.com/photo-1580582932707-520aed937b7b?auto=format&fit=crop&w=1000&q=85" alt="Siswa SMK belajar di ruang komputer">
                        <div class="photo-actions"><button type="button" aria-label="Bagikan">B</button><button type="button" aria-label="Simpan">S</button></div>
                        <div class="photo-caption"><strong>Wujudkan Impianmu Bersama Kami!</strong><small>Pendaftaran calon peserta didik baru secara online, mudah dan praktis.</small></div>
                        <a class="photo-cta" href="#pendaftaran">DAFTAR SEKARANG <span>&rarr;</span></a>
                    </div>
                </div>
            </div>
        </section>

        <section class="stats" id="profil" aria-label="Statistik sekolah">
            <div class="stats-grid">
                <article><strong><?= number_format($stats['total']) ?>+</strong><span>Pendaftar tercatat</span></article>
                <article><strong>2</strong><span>Jurusan unggulan</span></article>
                <article><strong>100%</strong><span>Siap kerja & berkarier</span></article>
                <article><strong>2026</strong><span>Tahun ajaran baru</span></article>
            </div>
        </section>

        <section class="section majors" id="jurusan">
            <div class="section-head">
                <div><span class="kicker">PILIHAN JURUSAN</span><h2>Pilihan Program Keahlian</h2></div>
                <p>Temukan bidang yang sesuai dengan minat dan bakatmu.</p>
            </div>
            <div class="major-grid">
                <article class="major-card rpl">
                    <div class="major-photo rpl-photo"></div>
                    <div><span>KODE / 01</span><h3>Rekayasa Perangkat Lunak</h3><p>Belajar membuat aplikasi, website, dan sistem digital modern yang bermanfaat.</p></div>
                    <div class="major-foot"><strong><?= $stats['rpl'] ?></strong><span>Pendaftar RPL</span></div>
                </article>
                <article class="major-card tkj">
                    <div class="major-photo tkj-photo"></div>
                    <div><span>NETWORK / 02</span><h3>Teknik Komputer & Jaringan</h3><p>Kuasi perangkat keras, jaringan, server, keamanan, dan teknologi infrastruktur.</p></div>
                    <div class="major-foot"><strong><?= $stats['tkj'] ?></strong><span>Pendaftar TKJ</span></div>
                </article>
            </div>
        </section>

        <section class="section registration" id="pendaftaran">
            <div class="form-shell">
                <aside class="form-aside">
                    <span class="kicker light">FORMULIR PPDB</span>
                    <h2>Mulai langkahmu hari ini.</h2>
                    <p>Lengkapi data dengan benar. Pastikan seluruh informasi sesuai dokumen resmi.</p>
                    <ol class="steps">
                        <li class="active"><span>1</span><div><strong>Isi data diri</strong><small>Lengkapi 9 kolom formulir</small></div></li>
                        <li><span>2</span><div><strong>Cek ringkasan</strong><small>Konfirmasi data pendaftaran</small></div></li>
                        <li><span>3</span><div><strong>Selesai</strong><small>Dapatkan nomor pendaftaran</small></div></li>
                    </ol>
                </aside>

                <div class="form-main">
                    <div class="form-heading">
                        <div><span>Calon Peserta Didik</span><h3>Data Pendaftaran</h3></div>
                        <span class="required-note"><i>*</i> Wajib diisi</span>
                    </div>
                    <form id="registrationForm" novalidate>
                        <div class="form-grid">
                            <label class="field full">
                                <span>Nama lengkap <i>*</i></span>
                                <input type="text" name="nama_lengkap" id="nama_lengkap" placeholder="Contoh: Ahmad Rizki Pratama" autocomplete="name">
                                <small class="error" data-error="nama_lengkap"></small>
                            </label>
                            <label class="field">
                                <span>NIS <i>*</i></span>
                                <input type="text" name="nis" id="nis" maxlength="10" inputmode="numeric" placeholder="10 digit" autocomplete="off">
                                <small class="error" data-error="nis"></small>
                            </label>
                            <label class="field">
                                <span>Nomor HP <i>*</i></span>
                                <input type="tel" name="no_hp" id="no_hp" maxlength="15" inputmode="tel" placeholder="08xxxxxxxxxx" autocomplete="tel">
                                <small class="error" data-error="no_hp"></small>
                            </label>
                            <label class="field">
                                <span>Tempat lahir <i>*</i></span>
                                <input type="text" name="tempat_lahir" id="tempat_lahir" placeholder="Kota/Kabupaten">
                                <small class="error" data-error="tempat_lahir"></small>
                            </label>
                            <label class="field">
                                <span>Tanggal lahir <i>*</i></span>
                                <input type="date" name="tanggal_lahir" id="tanggal_lahir">
                                <small class="error" data-error="tanggal_lahir"></small>
                            </label>
                            <fieldset class="field full gender">
                                <legend>Jenis kelamin <i>*</i></legend>
                                <label><input type="radio" name="jenis_kelamin" value="Laki-laki"><span>Laki-laki</span></label>
                                <label><input type="radio" name="jenis_kelamin" value="Perempuan"><span>Perempuan</span></label>
                                <small class="error" data-error="jenis_kelamin"></small>
                            </fieldset>
                            <label class="field full">
                                <span>Alamat <i>*</i></span>
                                <textarea name="alamat" id="alamat" rows="3" placeholder="Nama jalan, RT/RW, desa, kecamatan"></textarea>
                                <small class="error" data-error="alamat"></small>
                            </label>
                            <label class="field">
                                <span>Asal sekolah <i>*</i></span>
                                <input type="text" name="asal_sekolah" id="asal_sekolah" placeholder="Nama SMP/MTS">
                                <small class="error" data-error="asal_sekolah"></small>
                            </label>
                            <label class="field">
                                <span>Pilih jurusan <i>*</i></span>
                                <select name="jurusan" id="jurusan">
                                    <option value="">-- Pilih Jurusan --</option>
                                    <option value="RPL">Rekayasa Perangkat Lunak (RPL)</option>
                                    <option value="TKJ">Teknik Komputer & Jaringan (TKJ)</option>
                                </select>
                                <small class="error" data-error="jurusan"></small>
                            </label>
                        </div>
                        <button class="submit-btn" type="submit" id="submitBtn">Tinjau &amp; Konfirmasi <span>&rarr;</span></button>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="footer-inner">
            <a class="brand footer-brand" href="#top">
                <span class="brand-mark" aria-hidden="true">
                    <img src="assets/img/logo-smk-pgri-2.png" alt="Logo SMK PGRI 2 Ponorogo">
                </span>
                <span><strong>SMK PGRI 2 Ponorogo</strong><small>Pendidikan vokasi berkualitas</small></span>
            </a>
            <p>&copy; 2026 PPDB SMK PGRI 2 Ponorogo</p>
        </div>
    </footer>

    <div class="modal-backdrop" id="confirmModal" role="dialog" aria-modal="true" aria-labelledby="modalTitle" aria-hidden="true">
        <div class="modal-card">
            <button class="modal-close" type="button" id="modalClose" aria-label="Tutup">&times;</button>
            <div class="modal-icon">&#10003;</div>
            <span class="modal-kicker">RINGKASAN PENDAFTARAN</span>
            <h3 id="modalTitle">Pastikan data sudah benar</h3>
            <dl class="summary" id="summaryData"></dl>
            <div class="modal-actions">
                <button class="btn-edit" type="button" id="editBtn">Kembali Ubah</button>
                <button class="btn-confirm" type="button" id="confirmBtn">Kirim Pendaftaran</button>
            </div>
        </div>
    </div>

    <div class="toast" id="toast" role="alert" aria-live="polite">
        <span id="toastIcon">&#10003;</span>
        <div><strong id="toastTitle">Berhasil</strong><small id="toastMessage">Pendaftaran tersimpan.</small></div>
        <button type="button" id="toastClose" aria-label="Tutup">&times;</button>
    </div>

    <script src="assets/app.js"></script>
</body>
</html>

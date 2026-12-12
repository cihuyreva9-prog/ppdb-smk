<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Metode permintaan tidak valid.']);
    exit;
}

$nama = trim((string)($_POST['nama_lengkap'] ?? ''));
$nis = trim((string)($_POST['nis'] ?? ''));
$tempatLahir = trim((string)($_POST['tempat_lahir'] ?? ''));
$tanggalLahir = trim((string)($_POST['tanggal_lahir'] ?? ''));
$jenisKelamin = trim((string)($_POST['jenis_kelamin'] ?? ''));
$alamat = trim((string)($_POST['alamat'] ?? ''));
$asalSekolah = trim((string)($_POST['asal_sekolah'] ?? ''));
$noHp = trim((string)($_POST['no_hp'] ?? ''));
$jurusan = trim((string)($_POST['jurusan'] ?? ''));

$errors = [];
if ($nama === '') $errors['nama_lengkap'] = 'Nama lengkap wajib diisi.';
if (!preg_match('/^\d{10}$/', $nis)) $errors['nis'] = 'NIS harus terdiri dari tepat 10 digit.';
if ($tempatLahir === '') $errors['tempat_lahir'] = 'Tempat lahir wajib diisi.';
if ($tanggalLahir === '') $errors['tanggal_lahir'] = 'Tanggal lahir wajib diisi.';
if (!in_array($jenisKelamin, ['Laki-laki', 'Perempuan'], true)) $errors['jenis_kelamin'] = 'Pilih jenis kelamin.';
if ($alamat === '') $errors['alamat'] = 'Alamat wajib diisi.';
if ($asalSekolah === '') $errors['asal_sekolah'] = 'Asal sekolah wajib diisi.';
if (!preg_match('/^[0-9+\-\s]{10,15}$/', $noHp)) $errors['no_hp'] = 'Nomor HP tidak valid.';
if (!in_array($jurusan, ['RPL', 'TKJ'], true)) $errors['jurusan'] = 'Pilih jurusan RPL atau TKJ.';

if ($errors) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Periksa kembali data yang Anda isi.', 'errors' => $errors]);
    exit;
}

try {
    $db = connectDatabase();

    $check = $db->prepare('SELECT id FROM pendaftaran WHERE nis = ? LIMIT 1');
    $check->bind_param('s', $nis);
    $check->execute();
    $check->store_result();
    if ($check->num_rows > 0) {
        http_response_code(409);
        echo json_encode(['success' => false, 'message' => 'NIS sudah terdaftar sebelumnya.', 'errors' => ['nis' => 'NIS sudah terdaftar.']]);
        $check->close();
        $db->close();
        exit;
    }
    $check->close();

    $sql = 'INSERT INTO pendaftaran
        (nama_lengkap, nis, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, asal_sekolah, no_hp, jurusan)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)';
    $stmt = $db->prepare($sql);
    $stmt->bind_param(
        'sssssssss',
        $nama,
        $nis,
        $tempatLahir,
        $tanggalLahir,
        $jenisKelamin,
        $alamat,
        $asalSekolah,
        $noHp,
        $jurusan
    );

    if (!$stmt->execute()) {
        throw new RuntimeException('Data pendaftaran gagal disimpan.');
    }

    $id = $stmt->insert_id;
    $stmt->close();
    $db->close();

    echo json_encode([
        'success' => true,
        'message' => 'Pendaftaran berhasil disimpan.',
        'data' => [
            'id' => $id,
            'nama_lengkap' => $nama,
            'nis' => $nis,
            'jurusan' => $jurusan
        ]
    ]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

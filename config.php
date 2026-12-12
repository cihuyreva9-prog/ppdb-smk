<?php
declare(strict_types=1);

const DB_HOST = '127.0.0.1';
const DB_USER = 'root';
const DB_PASS = '';
const DB_NAME = 'db_ppdb';

function connectDatabase(): mysqli
{
    $mysqli = @new mysqli(DB_HOST, DB_USER, DB_PASS);
    if ($mysqli->connect_errno) {
        throw new RuntimeException('Koneksi MySQL gagal: ' . $mysqli->connect_error);
    }

    $mysqli->set_charset('utf8mb4');
    $mysqli->query('CREATE DATABASE IF NOT EXISTS `db_ppdb` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');

    if (!$mysqli->select_db(DB_NAME)) {
        throw new RuntimeException('Database db_ppdb tidak dapat dibuka.');
    }

    $mysqli->query(
        'CREATE TABLE IF NOT EXISTS `pendaftaran` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `nama_lengkap` VARCHAR(100) NOT NULL,
            `nis` VARCHAR(10) NOT NULL,
            `tempat_lahir` VARCHAR(50) NOT NULL,
            `tanggal_lahir` DATE NOT NULL,
            `jenis_kelamin` VARCHAR(20) NOT NULL,
            `alamat` TEXT NOT NULL,
            `asal_sekolah` VARCHAR(100) NOT NULL,
            `no_hp` VARCHAR(15) NOT NULL,
            `jurusan` VARCHAR(10) NOT NULL,
            `tanggal_daftar` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            UNIQUE KEY `uniq_nis` (`nis`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
    );

    return $mysqli;
}

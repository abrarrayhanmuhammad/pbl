<?php
session_start();

require_once __DIR__ . '/../app/config/database.php';
require_once __DIR__ . '/../app/config/log.php';
require_once __DIR__ . '/../app/config/config.php';

// Sinkronkan identitas sesi agar perubahan peran dari admin langsung berlaku.
if (!empty($_SESSION['id_pegawai'])) {
    $stmtPegawaiAktif = $pdo->prepare(
        'SELECT nama, role FROM pegawai WHERE id_pegawai = :id'
    );
    $stmtPegawaiAktif->execute(['id' => (int) $_SESSION['id_pegawai']]);
    $pegawaiAktif = $stmtPegawaiAktif->fetch(PDO::FETCH_ASSOC);

    if (!$pegawaiAktif) {
        session_unset();
        session_destroy();
        header('Location: /login');
        exit;
    }

    $_SESSION['nama'] = $pegawaiAktif['nama'];
    $_SESSION['role'] = $pegawaiAktif['role'];
}

require_once __DIR__ . '/../routes/web.php';
?>

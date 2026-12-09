<?php

require_once __DIR__ . '/../models/LogAktivitas.php';

class LogAktivitasController
{
    private LogAktivitas $logModel;

    public function __construct(PDO $db)
    {
        $this->logModel = new LogAktivitas($db);
    }

    public function index(): void
    {
        // Pastikan hanya superadmin yang bisa lihat log
        if (!isset($_SESSION['id_pegawai']) || strtolower($_SESSION['role'] ?? '') !== 'superadmin') {
            header('Location: /login');
            exit;
        }

        $perPage = 10;
        $kategori = $_GET['kategori'] ?? '';
        $keyword = trim($_GET['q'] ?? '');
        $currentPage = max(1, (int) ($_GET['page'] ?? 1));

        $logs = $this->logModel->getLogsPaginated(
            $perPage,
            ($currentPage - 1) * $perPage,
            $kategori,
            $keyword
        );

        // shortcut: halaman di luar rentang tampil kosong dengan total 0, upgrade ke redirect kalau mengganggu
        $totalLogs = (int) ($logs[0]['totalLog'] ?? 0);
        $totalPages = max(1, (int) ceil($totalLogs / $perPage));

        // Panggil view (sesuaikan path-nya dengan struktur foldermu)
        require_once __DIR__ . '/../views/log/log_aktivitas.php'; 
    }
}
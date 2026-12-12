<?php

require_once __DIR__ . '/../models/Pesanan.php';
require_once __DIR__ . '/../models/DropPoint.php';
require_once __DIR__ . '/../models/Layanan.php';
require_once __DIR__ . '/../models/TreatmentTambahan.php';
require_once __DIR__ . '/../models/Customer.php';
require_once __DIR__ . '/../models/LogAktivitas.php';
require_once __DIR__ . '/../models/DetailPesanan.php';

class PesananController
{
    private PDO $db;
    private Pesanan $pesananModel;
    private DropPoint $dropPointModel;
    private Layanan $layananModel;
    private TreatmentTambahan $treatmentTambahanModel;
    private Customer $customerModel;
    private LogAktivitas $logModel;
    private DetailPesanan $detailPesananModel;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        $this->pesananModel = new Pesanan($db);
        $this->dropPointModel = new DropPoint($db);
        $this->layananModel = new Layanan($db);
        $this->treatmentTambahanModel = new TreatmentTambahan($db);
        $this->customerModel = new Customer($db);
        $this->logModel = new LogAktivitas($db);
        $this->detailPesananModel = new DetailPesanan($db);
    }

    public function index(): void
    {
        if (!isset($_SESSION['id_pegawai'])) {
            header('Location: /login');
            exit;
        }

        $searchPesanan = trim((string) ($_GET['q'] ?? ''));
        $statusFilter = (string) ($_GET['status'] ?? '');
        $statusValid = ['', 'Menunggu', 'Diproses', 'Selesai', 'Diambil'];
        if (!in_array($statusFilter, $statusValid, true)) {
            $statusFilter = '';
        }

        $limitPesanan = 20;
        $totalPesanan = $this->pesananModel->countPesanan($searchPesanan, $statusFilter);
        $totalHalaman = max(1, (int) ceil($totalPesanan / $limitPesanan));
        $halamanAktif = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT, [
            'options' => ['default' => 1, 'min_range' => 1],
        ]);
        $halamanAktif = min($halamanAktif, $totalHalaman);
        $dataPesanan = $this->pesananModel->getAllPesanan(
            $limitPesanan,
            ($halamanAktif - 1) * $limitPesanan,
            $searchPesanan,
            $statusFilter
        );

        require_once __DIR__ . '/../views/pesanan/pesanan.php';
    }

    public function tambahPesanan(): void
    {
        if (!isset($_SESSION['id_pegawai'])) {
            header('Location: /login');
            exit;
        }

        $dropPoint = $this->dropPointModel->getDropPoint();
        $layanan = $this->layananModel->getLayanan();
        $getAllLayanan = $this->layananModel->getAllLayanan();
        $getAllPaket = $this->layananModel->getAllPaket();
        $treatment = $this->treatmentTambahanModel->getTreatmentTambahan();
        $customer = $this->customerModel->getAllCustomer();

        $treatmentKecepatan = $treatment['kecepatan'];
        $treatmentTambahan = $treatment['tambahan'];

        require_once __DIR__ . '/../views/pesanan/tambah_pesanan.php';
    }


    public function simpanPesanan(): void
    {
        if (!isset($_SESSION['id_pegawai'])) {
            header('Location: /login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirectWithPesananError('Permintaan tidak dapat diproses. Silakan coba kembali.', '/pesanan');
        }

        if (
            empty($_SESSION['csrf_token']) ||
            !is_string($_POST['csrf_token'] ?? null) ||
            !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
        ) {
            $this->redirectWithPesananError('Sesi formulir sudah berakhir. Muat ulang halaman lalu coba lagi.', '/pesanan/tambah');
        }

        $nama = trim($_POST['nama_pelanggan'] ?? '');
        $noWa = trim($_POST['no_wa'] ?? '');
        $tglMasuk = $_POST['tgl_masuk'] ?? '';
        $tglSelesai = $_POST['tgl_selesai'] ?? null;
        $metodeBayar = $_POST['metode_pembayaran'] ?? '';
        $dropPoint = $_POST['drop_point'] ?? '';

        $namaBarang = $_POST['nama_barang'] ?? [];
        $warnaBarang = $_POST['warna_barang'] ?? [];
        $layananIds = $_POST['layanan_id'] ?? [];
        $tipeLayanan = $_POST['tipe_layanan'] ?? [];
        $speed = $_POST['speed'] ?? [];
        $treatments = $_POST['treatment_tambahan'] ?? [];
        $catatan = $_POST['catatan'] ?? [];
        $hargaManual = is_array($_POST['harga_manual'] ?? null) ? $_POST['harga_manual'] : [];

        $uploadedFiles = [];

        $validDate = static function ($date): bool {
            if (!is_string($date) || $date === '') {
                return false;
            }

            $d = DateTime::createFromFormat('!Y-m-d', $date);

            return $d !== false && $d->format('Y-m-d') === $date;
        };

        if (
            $nama === '' ||
            strlen($nama) > 50 ||
            !preg_match('/^[0-9+\-\s]{8,15}$/', $noWa) ||
            !$validDate($tglMasuk)
        ) {
            $this->redirectWithPesananError('Periksa nama pelanggan, nomor WhatsApp, dan tanggal masuk.', '/pesanan/tambah');
        }

        if ($tglSelesai !== null && $tglSelesai !== '') {
            if (!$validDate($tglSelesai) || $tglSelesai < $tglMasuk) {
                $this->redirectWithPesananError('Tanggal selesai harus sama atau setelah tanggal masuk.', '/pesanan/tambah');
            }
        } else {
            $tglSelesai = null;
        }

        if (!in_array($metodeBayar, ['Cash', 'Transfer', 'QRIS'], true)) {
            $this->redirectWithPesananError('Pilih metode pembayaran yang tersedia.', '/pesanan/tambah');
        }

        if (
            !is_array($namaBarang) ||
            count($namaBarang) < 1 ||
            count($namaBarang) > 20 ||
            !is_array($warnaBarang) ||
            !is_array($layananIds) ||
            !is_array($tipeLayanan) ||
            !is_array($speed) ||
            !is_array($treatments) ||
            !is_array($catatan)
        ) {
            $this->redirectWithPesananError('Data barang belum lengkap atau jumlah barang melewati batas.', '/pesanan/tambah');
        }

        $itemIds = array_keys($namaBarang);

        foreach ([$warnaBarang, $layananIds, $tipeLayanan, $speed] as $field) {
            if (array_keys($field) !== $itemIds) {
                $this->redirectWithPesananError('Lengkapi data layanan dan warna untuk setiap barang.', '/pesanan/tambah');
            }
        }

        foreach ($itemIds as $id) {
            if (
                !isset($warnaBarang[$id], $layananIds[$id], $tipeLayanan[$id], $speed[$id]) ||
                trim((string) $namaBarang[$id]) === '' ||
                trim((string) $warnaBarang[$id]) === '' ||
                !ctype_digit((string) $layananIds[$id]) ||
                (int) $layananIds[$id] < 1 ||
                !in_array($tipeLayanan[$id], ['layanan', 'package'], true) ||
                !is_string($speed[$id]) ||
                !is_array($treatments[$id] ?? []) ||
                !is_string($catatan[$id] ?? '')
            ) {
                $this->redirectWithPesananError('Periksa kembali nama, warna, layanan, dan pilihan treatment barang.', '/pesanan/tambah');
            }

            foreach (($treatments[$id] ?? []) as $treatmentId) {
                if (
                    !is_scalar($treatmentId) ||
                    !ctype_digit((string) $treatmentId) ||
                    (int) $treatmentId < 1
                ) {
                    $this->redirectWithPesananError('Pilihan treatment tambahan tidak valid. Silakan pilih ulang.', '/pesanan/tambah');
                }
            }
        }

        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare(
                'SELECT id_customer, nama FROM customer WHERE no_hp = :no_hp LIMIT 1'
            );
            $stmt->execute(['no_hp' => $noWa]);
            $idCustomer = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($idCustomer) {
                if (strcasecmp(trim($idCustomer['nama']), trim($nama)) !== 0) {
                    throw new RuntimeException('Nomor WhatsApp tersebut sudah terdaftar atas nama pelanggan lain.');
                }

                $idCustomer = (int) $idCustomer['id_customer'];
            } else {
                $stmt = $this->db->prepare(
                    'INSERT INTO customer (nama, no_hp)
                 VALUES (:nama, :no_hp)
                 RETURNING id_customer'
                );
                $stmt->execute([
                    'nama' => $nama,
                    'no_hp' => $noWa
                ]);
                $idCustomer = (int) $stmt->fetchColumn();
            }

            $stmt = $this->db->prepare(
                "INSERT INTO pesanan
                (kode_pesanan, id_pegawai, id_customer, id_drop_point, tanggal_masuk, status,
                 metode_bayar, status_bayar, tanggal_selesai,
                 total_bayar, catatan, created_at)
             VALUES
                (:kode, :pegawai, :customer, :dropPoint, :masuk, 'Menunggu',
                 :metode, 'Belum Bayar', :selesai,
                 0, NULL, CURRENT_TIMESTAMP)
             RETURNING id_pesanan"
            );

            $kodePesanan = '#' . str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);

            $stmt->execute([
                'kode' => $kodePesanan,
                'pegawai' => $_SESSION['id_pegawai'],
                'customer' => $idCustomer,
                'dropPoint' => $dropPoint,
                'masuk' => $tglMasuk,
                'metode' => $metodeBayar,
                'selesai' => $tglSelesai
            ]);

            $idPesanan = (int) $stmt->fetchColumn();

            $totalBayar = 0;
            $referensiPesanan = $this->loadOrderReferences(
                $layananIds,
                $tipeLayanan,
                $speed,
                $treatments
            );

            $stmtDetail = $this->db->prepare(
                "INSERT INTO detail_pesanan
                (
                    id_pesanan,
                    id_layanan,
                    id_paket,
                    nama_barang,
                    warna,
                    jumlah,
                    harga_satuan,
                    subtotal,
                    status_pengerjaan,
                    foto_before,
                    catatan
                )
                VALUES
                (
                    :pesanan,
                    :layanan,
                    :paket,
                    :barang,
                    :warna,
                    1,
                    :harga,
                    :subtotal,
                    'Menunggu',
                    :foto,
                    :catatan
                )
                RETURNING id_detail_pesanan"
            );

            $stmtDetailTreatment = $this->db->prepare(
                'INSERT INTO detail_treatment_tambahan
                (id_detail_pesanan, id_treatment_tambahan, harga)
                VALUES (:detail, :treatment, :harga)'
            );

            foreach ($itemIds as $id) {
                $referensiId = (int) $layananIds[$id];
                $tipe = $tipeLayanan[$id];

                $idLayanan = null;
                $idPaket = null;
                $hargaTambahan = [];
                $selectedTreatments = [];


                if ($tipe === 'layanan') {
                    $referensiRow = $referensiPesanan['layanan'][$referensiId] ?? null;

                    if (!$referensiRow) {
                        throw new RuntimeException('Layanan tidak ditemukan.');
                    }

                    $idLayanan = $referensiId;
                    $hargaLayanan = (int) $referensiRow['harga_min'];
                } elseif ($tipe === 'package') {
                    $referensiRow = $referensiPesanan['paket'][$referensiId] ?? null;

                    if (!$referensiRow) {
                        throw new RuntimeException('Paket tidak ditemukan.');
                    }

                    $idPaket = $referensiId;
                    $hargaLayanan = (int) $referensiRow['harga'];
                } else {
                    throw new RuntimeException('Tipe layanan tidak valid.');
                }

                if ($speed[$id] !== 'reguler') {
                    $selectedTreatments[] = (int) $speed[$id];
                }

                foreach (($treatments[$id] ?? []) as $treatmentId) {

                    $treatmentId = (int) $treatmentId;

                    if (!in_array($treatmentId, $selectedTreatments, true)) {
                        $selectedTreatments[] = $treatmentId;
                    }
                }

                foreach ($selectedTreatments as $treatmentId) {
                    $row = $referensiPesanan['treatment'][$treatmentId] ?? null;

                    if (!$row) {
                        throw new RuntimeException('Treatment tidak ditemukan.');
                    }

                    $hargaTambahan[$treatmentId] = $this->resolveHargaTreatment($row, $hargaManual[$id][$treatmentId] ?? null);
                }

                $subtotal = $hargaLayanan + array_sum($hargaTambahan);


                $fotoPath = null;
                $files = $_FILES['foto_before'] ?? null;

                if (
                    !is_array($files) ||
                    !isset($files['error'][$id]) ||
                    $files['error'][$id] === UPLOAD_ERR_NO_FILE
                ) {
                    throw new RuntimeException(
                        'Foto Before wajib diunggah untuk setiap barang.'
                    );
                }

                $error = $files['error'][$id];

                if ($error !== UPLOAD_ERR_OK) {
                    throw new RuntimeException('Upload foto gagal.');
                }

                $tmpName = $files['tmp_name'][$id];
                $size = (int) $files['size'][$id];

                if (
                    !is_uploaded_file($tmpName) ||
                    $size < 1 ||
                    $size > 5 * 1024 * 1024
                ) {
                    throw new RuntimeException(
                        'Foto tidak valid atau melebihi 5 MB.'
                    );
                }

                $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmpName);

                $extensions = [
                    'image/jpeg' => 'jpg',
                    'image/png' => 'png',
                    'image/webp' => 'webp'
                ];

                if (!isset($extensions[$mime])) {
                    throw new RuntimeException(
                        'Foto harus JPG, PNG, atau WEBP.'
                    );
                }

                $folder = dirname(__DIR__, 2) . '/public/uploads/pesanan/before';

                if (!is_dir($folder) && !mkdir($folder, 0755, true)) {
                    throw new RuntimeException(
                        'Folder upload gagal dibuat.'
                    );
                }

                $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];

                $destination = $folder . '/' . $filename;

                if (!move_uploaded_file($tmpName, $destination)) {
                    throw new RuntimeException('Foto gagal disimpan.');
                }

                $fotoPath = 'uploads/pesanan/before/' . $filename;
                $uploadedFiles[] = $destination;


                $stmtDetail->execute([
                    'pesanan' => $idPesanan,
                    'layanan' => $idLayanan,
                    'paket' => $idPaket,
                    'barang' => trim($namaBarang[$id]),
                    'warna' => trim($warnaBarang[$id]),
                    'harga' => $hargaLayanan,
                    'subtotal' => $subtotal,
                    'foto' => $fotoPath,
                    'catatan' => trim($catatan[$id] ?? '') ?: null
                ]);

                $idDetail = (int) $stmtDetail->fetchColumn();

                foreach ($hargaTambahan as $treatmentId => $harga) {
                    $stmtDetailTreatment->execute([
                        'detail' => $idDetail,
                        'treatment' => $treatmentId,
                        'harga' => $harga
                    ]);
                }

                $totalBayar += $subtotal;
            }

            $stmt = $this->db->prepare(
                'UPDATE pesanan
                SET total_bayar = :total
                WHERE id_pesanan = :id'
            );

            $stmt->execute([
                'total' => $totalBayar,
                'id' => $idPesanan
            ]);

            $this->db->commit();

            catatLog(
                $this->db,
                'Pesanan',
                'Pesanan Baru',
                $kodePesanan,
                'Membuat pesanan baru ' . $kodePesanan . ' dengan total Rp ' . number_format((int) $totalBayar, 0, ',', '.') . '.'
            );

            $_SESSION['success'] = 'Pesanan berhasil ditambahkan.';
            header('Location: /pesanan');
            exit;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            foreach ($uploadedFiles as $file) {
                if (is_file($file)) {
                    unlink($file);
                }
            }

            error_log('simpanPesanan: ' . $e->getMessage() . ' | ' . $e->getFile() . ':' . $e->getLine());
            $pesanAman = $e instanceof RuntimeException && !($e instanceof PDOException)
                ? $e->getMessage()
                : 'Pesanan belum berhasil disimpan. Silakan coba lagi.';
            $this->redirectWithPesananError($pesanAman, '/pesanan/tambah');
        }
    }


    public function editPesanan(): void
    {
        if (!isset($_SESSION['id_pegawai'])) {
            header('Location: /login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            header('Location: /pesanan');
            exit;
        }

        $idPesanan = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$idPesanan || $idPesanan < 1) {
            header('Location: /pesanan');
            exit;
        }

        try {
            $sql = "
                SELECT
                    p.id_pesanan,
                    p.kode_pesanan,
                    p.tanggal_masuk,
                    p.tanggal_selesai,
                    p.status,
                    p.status_bayar,
                    p.metode_bayar,
                    p.total_bayar,
                    p.catatan AS catatan_pesanan,
                    c.nama AS nama_customer,
                    c.no_hp,
                    d.alamat_lokasi,
                    p.id_drop_point,
                   (
                    SELECT MAX(
                        p.tanggal_masuk
                        + (
                            CASE
                                -- Express memiliki prioritas tertinggi
                                WHEN EXISTS (
                                    SELECT 1
                                    FROM detail_treatment_tambahan dtt
                                    JOIN treatment_tambahan tt
                                        ON tt.id_treatment_tambahan = dtt.id_treatment_tambahan
                                    WHERE dtt.id_detail_pesanan = dp2.id_detail_pesanan
                                    AND tt.nama_treatment = 'Express'
                                )
                                THEN (
                                    SELECT MAX(
                                        COALESCE(tt.estimasi_max_hari, tt.estimasi_min_hari, 0)
                                    )
                                    FROM detail_treatment_tambahan dtt
                                    JOIN treatment_tambahan tt
                                        ON tt.id_treatment_tambahan = dtt.id_treatment_tambahan
                                    WHERE dtt.id_detail_pesanan = dp2.id_detail_pesanan
                                    AND tt.nama_treatment = 'Express'
                                )

                                -- Prioritas menjadi pilihan kedua
                                WHEN EXISTS (
                                    SELECT 1
                                    FROM detail_treatment_tambahan dtt
                                    JOIN treatment_tambahan tt
                                        ON tt.id_treatment_tambahan = dtt.id_treatment_tambahan
                                    WHERE dtt.id_detail_pesanan = dp2.id_detail_pesanan
                                    AND tt.nama_treatment = 'Prioritas'
                                )
                                THEN (
                                    SELECT MAX(
                                        COALESCE(tt.estimasi_max_hari, tt.estimasi_min_hari, 0)
                                    )
                                    FROM detail_treatment_tambahan dtt
                                    JOIN treatment_tambahan tt
                                        ON tt.id_treatment_tambahan = dtt.id_treatment_tambahan
                                    WHERE dtt.id_detail_pesanan = dp2.id_detail_pesanan
                                    AND tt.nama_treatment = 'Prioritas'
                                )

                                -- Jika tidak ada Express/Prioritas,
                                -- ambil estimasi paling lama dari layanan/paket dan extra treatment
                                ELSE GREATEST(
                                    COALESCE(
                                        l2.estimasi_max_hari,
                                        l2.estimasi_min_hari,
                                        pk.estimasi_max_hari,
                                        pk.estimasi_min_hari,
                                        0
                                    ),
                                    COALESCE(
                                        (
                                            SELECT MAX(
                                                COALESCE(
                                                    tt.estimasi_max_hari,
                                                    tt.estimasi_min_hari,
                                                    0
                                                )
                                            )
                                            FROM detail_treatment_tambahan dtt
                                            JOIN treatment_tambahan tt
                                                ON tt.id_treatment_tambahan = dtt.id_treatment_tambahan
                                            WHERE dtt.id_detail_pesanan = dp2.id_detail_pesanan
                                        ),
                                        0
                                    )
                                )
                            END
                        )
                    )
                    FROM detail_pesanan dp2
                    LEFT JOIN layanan l2
                        ON l2.id_layanan = dp2.id_layanan
                    LEFT JOIN paket pk
                        ON pk.id_paket = dp2.id_paket
                    WHERE dp2.id_pesanan = p.id_pesanan
                ) AS estimasi_selesai
                FROM pesanan p
                JOIN customer c
                    ON c.id_customer = p.id_customer
                LEFT JOIN drop_point d
                    ON d.id_drop_point = p.id_drop_point
                WHERE p.id_pesanan = :id
                LIMIT 1
            ";

            $stmt = $this->db->prepare($sql);
            $stmt->execute(['id' => $idPesanan]);
            $pesanan = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$pesanan) {
                $this->redirectWithPesananError('Pesanan tidak ditemukan.', '/pesanan');
            }

            $barang = $this->detailPesananModel->getBarangByPesananId($idPesanan);

            $sqlDropPoint = "
                SELECT id_drop_point, alamat_lokasi
                FROM drop_point
                ORDER BY alamat_lokasi
            ";

            $stmtDropPoint = $this->db->query($sqlDropPoint);
            $dropPoints = $stmtDropPoint->fetchAll(PDO::FETCH_ASSOC);

            $layanan = $this->layananModel->getLayanan();
            $getAllLayanan = $this->layananModel->getAllLayanan();
            $getAllPaket = $this->layananModel->getAllPaket();
            $treatment = $this->treatmentTambahanModel->getTreatmentTambahan();

            $treatmentKecepatan = $treatment['kecepatan'];
            $treatmentTambahan = $treatment['tambahan'];
            $customer = $this->customerModel->getAllCustomer();

            require_once __DIR__ . '/../views/pesanan/edit_pesanan.php';
        } catch (\Throwable $e) {
            error_log('Halaman edit pesanan gagal dimuat: ' . $e->getMessage());
            $this->redirectWithPesananError('Form edit pesanan belum dapat dimuat. Silakan coba lagi.', '/pesanan');
        }
    }



    public function simpanEditPesanan(): void
    {
        if (!isset($_SESSION['id_pegawai'])) {
            header('Location: /login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirectWithPesananError('Permintaan tidak dapat diproses. Silakan coba kembali.', '/pesanan');
        }

        if (
            empty($_SESSION['csrf_token']) ||
            !is_string($_POST['csrf_token'] ?? null) ||
            !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
        ) {
            $this->redirectWithPesananError('Sesi formulir sudah berakhir. Muat ulang halaman lalu coba lagi.', '/pesanan');
        }

        $idPesanan = filter_var(
            $_POST['id_pesanan'] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($idPesanan === false || $idPesanan === null || $idPesanan < 1) {
            $this->redirectWithPesananError('Pesanan tidak ditemukan. Silakan pilih pesanan kembali.', '/pesanan');
        }

        $urlEdit = '/pesanan/edit?id=' . (int) $idPesanan;
        $urlKembali = '/pesanan';
        $returnUrl = $_POST['return_url'] ?? null;
        if (
            is_string($returnUrl) &&
            str_starts_with($returnUrl, '/pesanan') &&
            !str_starts_with($returnUrl, '//') &&
            !str_contains($returnUrl, "\r") &&
            !str_contains($returnUrl, "\n") &&
            parse_url($returnUrl, PHP_URL_PATH) === '/pesanan'
        ) {
            $urlKembali = $returnUrl;
        }

        $nama = trim($_POST['nama_customer'] ?? '');
        $noWa = trim($_POST['no_wa'] ?? '');
        $tglMasuk = $_POST['tgl_masuk'] ?? '';
        $dropPoint = $_POST['drop_point'] ?? '';

        $status = $_POST['status'] ?? null;
        $statusBayar = $_POST['status_bayar'] ?? null;

        $urutanStatus = ['Menunggu' => 0, 'Diproses' => 1, 'Selesai' => 2, 'Diambil' => 3];
        if (!is_string($status) || !array_key_exists($status, $urutanStatus)) {
            $this->redirectWithPesananError('Status pesanan tidak valid.', $urlEdit);
        }

        $namaBarang = $_POST['nama_barang'] ?? [];
        $warnaBarang = $_POST['warna_barang'] ?? [];
        $layananIds = $_POST['layanan_id'] ?? [];
        $tipeLayanan = $_POST['tipe_layanan'] ?? [];
        $speed = $_POST['speed'] ?? [];
        $treatments = $_POST['treatment_tambahan'] ?? [];
        $catatan = $_POST['catatan'] ?? [];
        $detailPost = $_POST['id_detail_pesanan'] ?? [];
        $hargaManual = is_array($_POST['harga_manual'] ?? null) ? $_POST['harga_manual'] : [];

        $uploadedFiles = [];
        $fotoUntukDihapus = [];

        $validDate = static function ($date): bool {
            if (!is_string($date) || $date === '') {
                return false;
            }

            $d = DateTime::createFromFormat('!Y-m-d', $date);

            return $d !== false && $d->format('Y-m-d') === $date;
        };

        if (
            !is_string($nama) ||
            $nama === '' ||
            strlen($nama) > 50 ||
            !is_string($noWa) ||
            !preg_match('/^[0-9+\-\s]{8,15}$/', $noWa) ||
            !$validDate($tglMasuk)
        ) {
            $this->redirectWithPesananError('Periksa nama pelanggan, nomor WhatsApp, dan tanggal masuk.', $urlEdit);
        }

        if (
            !is_array($namaBarang) ||
            count($namaBarang) < 1 ||
            count($namaBarang) > 20 ||
            !is_array($warnaBarang) ||
            !is_array($layananIds) ||
            !is_array($tipeLayanan) ||
            !is_array($speed) ||
            !is_array($treatments) ||
            !is_array($catatan) ||
            !is_array($detailPost)
        ) {
            $this->redirectWithPesananError('Data barang belum lengkap atau jumlah barang melewati batas.', $urlEdit);
        }

        $itemIds = array_keys($namaBarang);

        $fieldNames = [
            'warna_barang' => $warnaBarang,
            'layanan_id' => $layananIds,
            'tipe_layanan' => $tipeLayanan,
            'speed' => $speed
        ];

        foreach ($fieldNames as $fieldName => $field) {
            foreach ($itemIds as $formId) {
                if (!array_key_exists($formId, $field)) {
                    $this->redirectWithPesananError('Lengkapi data layanan dan warna untuk setiap barang.', $urlEdit);
                }
            }
        }

        foreach ($itemIds as $formId) {
            if (
                !isset(
                    $warnaBarang[$formId],
                    $layananIds[$formId],
                    $tipeLayanan[$formId],
                    $speed[$formId]
                ) ||
                !is_string($namaBarang[$formId]) ||
                trim($namaBarang[$formId]) === '' ||
                !is_string($warnaBarang[$formId]) ||
                trim($warnaBarang[$formId]) === '' ||
                !is_scalar($layananIds[$formId]) ||
                !ctype_digit((string) $layananIds[$formId]) ||
                (int) $layananIds[$formId] < 1 ||
                !in_array($tipeLayanan[$formId], ['layanan', 'package'], true) ||
                !is_string($speed[$formId]) ||
                !is_array($treatments[$formId] ?? []) ||
                !is_string($catatan[$formId] ?? '')
            ) {
                $this->redirectWithPesananError('Periksa kembali nama, warna, layanan, dan pilihan treatment barang.', $urlEdit);
            }

            foreach (($treatments[$formId] ?? []) as $treatmentId) {
                if (
                    !is_scalar($treatmentId) ||
                    !ctype_digit((string) $treatmentId) ||
                    (int) $treatmentId < 1
                ) {
                    $this->redirectWithPesananError('Pilihan treatment tambahan tidak valid. Silakan pilih ulang.', $urlEdit);
                }
            }
        }

        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare(
            'SELECT id_pesanan, id_customer, metode_bayar, status, status_bayar, total_bayar, tanggal_selesai 
             FROM pesanan
             WHERE id_pesanan = :id
             FOR UPDATE'
            );

            $stmt->execute(['id' => $idPesanan]);
            $pesananLama = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$pesananLama) {
                throw new RuntimeException('Pesanan tidak ditemukan.');
            }

            $statusLama = $pesananLama['status'];
            if (
                !array_key_exists($statusLama, $urutanStatus) ||
                abs($urutanStatus[$status] - $urutanStatus[$statusLama]) > 1
            ) {
                throw new RuntimeException('Status hanya dapat berpindah satu tahap: Menunggu, Diproses, Selesai, lalu Diambil.');
            }

            // Abaikan tanggal dari klien; tanggal aktual ditetapkan oleh database.

            $stmt = $this->db->prepare(
                'SELECT id_detail_pesanan, foto_before, foto_sesudah
             FROM detail_pesanan
             WHERE id_pesanan = :id
             FOR UPDATE'
            );

            $stmt->execute(['id' => $idPesanan]);
            $detailLamaRows = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $detailLama = [];
            $fotoLama = [];
            $fotoAfterLama = [];

            foreach ($detailLamaRows as $row) {
                $idDetailLama = (int) $row['id_detail_pesanan'];

                $detailLama[] = $idDetailLama;
                $fotoLama[$idDetailLama] = $row['foto_before'];
                $fotoAfterLama[$idDetailLama] = $row['foto_sesudah'];
            }

            $formDetailMap = [];
            $detailAktif = [];

            foreach ($detailPost as $formId => $databaseId) {
                if (!array_key_exists($formId, $namaBarang)) {
                    continue;
                }

                if (
                    !is_scalar($databaseId) ||
                    !ctype_digit((string) $databaseId) ||
                    (int) $databaseId < 1
                ) {
                    throw new RuntimeException('ID detail barang tidak valid.');
                }

                $databaseId = (int) $databaseId;

                if (!in_array($databaseId, $detailLama, true)) {
                    throw new RuntimeException(
                        'Detail barang tidak sesuai dengan pesanan.'
                    );
                }

                if (in_array($databaseId, $detailAktif, true)) {
                    throw new RuntimeException(
                        'ID detail barang dikirim lebih dari sekali.'
                    );
                }

                $detailAktif[] = $databaseId;
                $formDetailMap[(string) $formId] = $databaseId;
            }

            $detailDihapus = array_diff($detailLama, $detailAktif);

            if (in_array($status, ['Selesai', 'Diambil'], true)) {
                $filesAfter = $_FILES['foto_after'] ?? [];
                foreach ($itemIds as $formId) {
                    $idDetail = $formDetailMap[(string) $formId] ?? null;
                    $fotoAfterSudahAda = $idDetail !== null && !empty($fotoAfterLama[$idDetail]);
                    $errorUpload = $filesAfter['error'][$formId] ?? UPLOAD_ERR_NO_FILE;
                    if (!$fotoAfterSudahAda && $errorUpload === UPLOAD_ERR_NO_FILE) {
                        throw new RuntimeException(
                            'Foto After wajib diunggah untuk barang: '
                                . trim($namaBarang[$formId])
                                . ' sebelum status diubah menjadi ' . $status . '.'
                        );
                    }
                }
            }

            foreach ($detailDihapus as $idDetail) {
                if (!empty($fotoLama[$idDetail])) {
                    $fotoUntukDihapus[] = $fotoLama[$idDetail];
                }

                if (!empty($fotoAfterLama[$idDetail])) {
                    $fotoUntukDihapus[] = $fotoAfterLama[$idDetail];
                }
            }

            $stmtHapusTreatment = $this->db->prepare(
                'DELETE FROM detail_treatment_tambahan
             WHERE id_detail_pesanan = :id'
            );

            $stmtHapusDetail = $this->db->prepare(
                'DELETE FROM detail_pesanan
             WHERE id_detail_pesanan = :id
               AND id_pesanan = :pesanan'
            );

            foreach ($detailDihapus as $idDetail) {
                $stmtHapusTreatment->execute(['id' => $idDetail]);

                $stmtHapusDetail->execute([
                    'id' => $idDetail,
                    'pesanan' => $idPesanan,
                ]);
            }

            $stmt = $this->db->prepare(
                'SELECT id_customer
             FROM customer
             WHERE no_hp = :no_hp
             LIMIT 1'
            );

            $stmt->execute(['no_hp' => $noWa]);
            $idCustomer = $stmt->fetchColumn();

            if ($idCustomer !== false) {
                $idCustomer = (int) $idCustomer;

                $stmt = $this->db->prepare(
                    'UPDATE customer
                 SET nama = :nama
                 WHERE id_customer = :id'
                );

                $stmt->execute([
                    'nama' => $nama,
                    'id' => $idCustomer,
                ]);
            } else {
                $stmt = $this->db->prepare(
                    'INSERT INTO customer (nama, no_hp)
                 VALUES (:nama, :no_hp)
                 RETURNING id_customer'
                );

                $stmt->execute([
                    'nama' => $nama,
                    'no_hp' => $noWa,
                ]);

                $idCustomer = (int) $stmt->fetchColumn();
            }

            $stmt = $this->db->prepare(
                'UPDATE pesanan
             SET id_customer = :customer,
                 id_drop_point = :drop_point,
                 tanggal_masuk = :masuk,
                 tanggal_selesai = CASE
                     WHEN :status_tanggal = \'Selesai\' THEN
                         CASE WHEN status <> \'Selesai\' THEN CURRENT_DATE ELSE COALESCE(tanggal_selesai, CURRENT_DATE) END
                     WHEN :status_tanggal IN (\'Menunggu\', \'Diproses\') THEN NULL
                     ELSE tanggal_selesai
                 END,
                 status = COALESCE(:status, status),
                 status_bayar = COALESCE(:status_bayar, status_bayar)
             WHERE id_pesanan = :id'
            );

            $stmt->execute([
                'customer' => $idCustomer,
                'drop_point' => $dropPoint !== '' ? $dropPoint : null,
                'masuk' => $tglMasuk,
                'status_tanggal' => $status,
                'status' => $status,
                'status_bayar' => $statusBayar,
                'id' => $idPesanan,
            ]);

            $stmtUpdateDetail = $this->db->prepare(
                'UPDATE detail_pesanan
             SET id_layanan = :layanan,
                 id_paket = :paket,
                 nama_barang = :barang,
                 warna = :warna,
                 jumlah = 1,
                 harga_satuan = :harga,
                 subtotal = :subtotal,
                 catatan = :catatan,
                 foto_before = COALESCE(:foto, foto_before),
                 foto_sesudah = COALESCE(:foto_after, foto_sesudah)
             WHERE id_detail_pesanan = :detail
               AND id_pesanan = :pesanan'
            );

            $stmtInsertDetail = $this->db->prepare(
                "INSERT INTO detail_pesanan
             (
                 id_pesanan, id_layanan, id_paket,
                 nama_barang, warna, jumlah, harga_satuan,
                 subtotal, status_pengerjaan, foto_before,
                 foto_sesudah, catatan
             )
             VALUES
             (
                 :pesanan, :layanan, :paket,
                 :barang, :warna, 1, :harga,
                 :subtotal, 'Menunggu', :foto,
                 :foto_after, :catatan
             )
             RETURNING id_detail_pesanan"
            );

            $stmtHapusTreatmentPerDetail = $this->db->prepare(
                'DELETE FROM detail_treatment_tambahan
             WHERE id_detail_pesanan = :id'
            );

            $stmtInsertTreatment = $this->db->prepare(
                'INSERT INTO detail_treatment_tambahan
             (id_detail_pesanan, id_treatment_tambahan, harga)
             VALUES (:detail, :treatment, :harga)'
            );

            $totalBayar = 0;
            $referensiPesanan = $this->loadOrderReferences(
                $layananIds,
                $tipeLayanan,
                $speed,
                $treatments
            );

            foreach ($itemIds as $formId) {
                $referensiId = (int) $layananIds[$formId];
                $tipe = $tipeLayanan[$formId];

                $idLayanan = null;
                $idPaket = null;

                if ($tipe === 'layanan') {
                    $referensiRow = $referensiPesanan['layanan'][$referensiId] ?? null;

                    if (!$referensiRow) {
                        throw new RuntimeException('Layanan tidak ditemukan.');
                    }

                    $idLayanan = $referensiId;
                    $hargaLayanan = (int) $referensiRow['harga_min'];
                } else {
                    $referensiRow = $referensiPesanan['paket'][$referensiId] ?? null;

                    if (!$referensiRow) {
                        throw new RuntimeException('Paket tidak ditemukan.');
                    }

                    $idPaket = $referensiId;
                    $hargaLayanan = (int) $referensiRow['harga'];
                }

                $selectedTreatments = [];

                if ($speed[$formId] !== 'reguler') {
                    if (
                        !ctype_digit((string) $speed[$formId]) ||
                        (int) $speed[$formId] < 1
                    ) {
                        throw new RuntimeException('Pilihan speed tidak valid.');
                    }

                    $selectedTreatments[] = (int) $speed[$formId];
                }

                foreach (($treatments[$formId] ?? []) as $treatmentId) {
                    $treatmentId = (int) $treatmentId;

                    if (!in_array($treatmentId, $selectedTreatments, true)) {
                        $selectedTreatments[] = $treatmentId;
                    }
                }

                $hargaTambahan = [];

                foreach ($selectedTreatments as $treatmentId) {
                    $row = $referensiPesanan['treatment'][$treatmentId] ?? null;

                    if (!$row) {
                        throw new RuntimeException('Treatment tidak ditemukan.');
                    }

                    $hargaTambahan[$treatmentId] = $this->resolveHargaTreatment($row, $hargaManual[$formId][$treatmentId] ?? null);
                }

                $subtotal = $hargaLayanan + array_sum($hargaTambahan);

                $fotoPath = null;
                $files = $_FILES['foto_before'] ?? null;

                if (
                    is_array($files) &&
                    isset($files['error'][$formId]) &&
                    $files['error'][$formId] !== UPLOAD_ERR_NO_FILE
                ) {
                    $error = $files['error'][$formId];

                    if ($error !== UPLOAD_ERR_OK) {
                        throw new RuntimeException('Upload foto before gagal.');
                    }

                    $tmpName = $files['tmp_name'][$formId];
                    $size = (int) $files['size'][$formId];

                    if (
                        !is_uploaded_file($tmpName) ||
                        $size < 1 ||
                        $size > 5 * 1024 * 1024
                    ) {
                        throw new RuntimeException(
                            'Foto before tidak valid atau melebihi 5 MB.'
                        );
                    }

                    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmpName);

                    $extensions = [
                        'image/jpeg' => 'jpg',
                        'image/png' => 'png',
                        'image/webp' => 'webp',
                    ];

                    if (!isset($extensions[$mime])) {
                        throw new RuntimeException(
                            'Foto before harus JPG, PNG, atau WEBP.'
                        );
                    }

                    $folder = dirname(__DIR__, 2)
                        . '/public/uploads/pesanan/before';

                    if (!is_dir($folder) && !mkdir($folder, 0755, true)) {
                        throw new RuntimeException(
                            'Folder upload foto before gagal dibuat.'
                        );
                    }

                    $filename = bin2hex(random_bytes(16))
                        . '.'
                        . $extensions[$mime];

                    $destination = $folder . '/' . $filename;

                    if (!move_uploaded_file($tmpName, $destination)) {
                        throw new RuntimeException('Foto before gagal disimpan.');
                    }

                    $fotoPath = 'uploads/pesanan/before/' . $filename;
                    $uploadedFiles[] = $destination;
                }

                $fotoAfterPath = null;
                $filesAfter = $_FILES['foto_after'] ?? null;

                if (
                    is_array($filesAfter) &&
                    isset($filesAfter['error'][$formId]) &&
                    $filesAfter['error'][$formId] !== UPLOAD_ERR_NO_FILE
                ) {
                    $error = $filesAfter['error'][$formId];

                    if ($error !== UPLOAD_ERR_OK) {
                        throw new RuntimeException('Upload foto after gagal.');
                    }

                    $tmpName = $filesAfter['tmp_name'][$formId];
                    $size = (int) $filesAfter['size'][$formId];

                    if (
                        !is_uploaded_file($tmpName) ||
                        $size < 1 ||
                        $size > 5 * 1024 * 1024
                    ) {
                        throw new RuntimeException(
                            'Foto after tidak valid atau melebihi 5 MB.'
                        );
                    }

                    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmpName);

                    $extensions = [
                        'image/jpeg' => 'jpg',
                        'image/png' => 'png',
                        'image/webp' => 'webp',
                    ];

                    if (!isset($extensions[$mime])) {
                        throw new RuntimeException(
                            'Foto after harus JPG, PNG, atau WEBP.'
                        );
                    }

                    $folder = dirname(__DIR__, 2)
                        . '/public/uploads/pesanan/after';

                    if (!is_dir($folder) && !mkdir($folder, 0755, true)) {
                        throw new RuntimeException(
                            'Folder upload foto after gagal dibuat.'
                        );
                    }

                    $filename = bin2hex(random_bytes(16))
                        . '.'
                        . $extensions[$mime];

                    $destination = $folder . '/' . $filename;

                    if (!move_uploaded_file($tmpName, $destination)) {
                        throw new RuntimeException('Foto after gagal disimpan.');
                    }

                    $fotoAfterPath = 'uploads/pesanan/after/' . $filename;
                    $uploadedFiles[] = $destination;
                }

                $idDetail = $formDetailMap[(string) $formId] ?? null;

                if ($idDetail !== null) {
                    if (
                        $fotoPath !== null &&
                        !empty($fotoLama[$idDetail])
                    ) {
                        $fotoUntukDihapus[] = $fotoLama[$idDetail];
                    }

                    if (
                        $fotoAfterPath !== null &&
                        !empty($fotoAfterLama[$idDetail])
                    ) {
                        $fotoUntukDihapus[] = $fotoAfterLama[$idDetail];
                    }
                }

                $params = [
                    'pesanan' => $idPesanan,
                    'layanan' => $idLayanan,
                    'paket' => $idPaket,
                    'barang' => trim($namaBarang[$formId]),
                    'warna' => trim($warnaBarang[$formId]),
                    'harga' => $hargaLayanan,
                    'subtotal' => $subtotal,
                    'catatan' => trim($catatan[$formId] ?? '') ?: null,
                ];

                if ($idDetail !== null) {
                    $stmtUpdateDetail->execute($params + [
                        'foto' => $fotoPath,
                        'foto_after' => $fotoAfterPath,
                        'detail' => $idDetail,
                    ]);

                    if ($stmtUpdateDetail->rowCount() === 0) {
                        $cek = $this->db->prepare(
                            'SELECT 1
                         FROM detail_pesanan
                         WHERE id_detail_pesanan = :detail
                           AND id_pesanan = :pesanan'
                        );

                        $cek->execute([
                            'detail' => $idDetail,
                            'pesanan' => $idPesanan,
                        ]);

                        if (!$cek->fetchColumn()) {
                            throw new RuntimeException(
                                'Detail barang tidak ditemukan.'
                            );
                        }
                    }
                } else {
                    $stmtInsertDetail->execute($params + [
                        'foto' => $fotoPath,
                        'foto_after' => $fotoAfterPath,
                    ]);

                    $idDetail = (int) $stmtInsertDetail->fetchColumn();
                }

                $stmtHapusTreatmentPerDetail->execute([
                    'id' => $idDetail,
                ]);

                foreach ($hargaTambahan as $treatmentId => $harga) {
                    $stmtInsertTreatment->execute([
                        'detail' => $idDetail,
                        'treatment' => $treatmentId,
                        'harga' => $harga,
                    ]);
                }

                $totalBayar += $subtotal;
            }

            $stmt = $this->db->prepare(
                'UPDATE pesanan
             SET total_bayar = :total
             WHERE id_pesanan = :id'
            );

            $stmt->execute([
                'total' => $totalBayar,
                'id' => $idPesanan,
            ]);

            $this->db->commit();

            $kode = ambilKodePesanan($this->db, (int) $idPesanan);

            $perubahan = [];

            if ($status !== null && $status !== $pesananLama['status']) {
                $perubahan[] = 'status ' . $pesananLama['status'] . ' menjadi ' . $status;
            }

            if ($statusBayar !== null && $statusBayar !== $pesananLama['status_bayar']) {
                $perubahan[] = 'status bayar ' . $pesananLama['status_bayar'] . ' menjadi ' . $statusBayar;
            }

            if ((int) $pesananLama['total_bayar'] !== (int) $totalBayar) {
                $perubahan[] = 'total Rp ' . number_format((int) $pesananLama['total_bayar'], 0, ',', '.')
                    . ' menjadi Rp ' . number_format((int) $totalBayar, 0, ',', '.');
            }

            $keterangan = $perubahan
                ? 'Memperbarui pesanan ' . $kode . ': ' . implode('; ', $perubahan) . '.'
                : 'Memperbarui data pesanan ' . $kode . ' (status, status bayar, dan total tidak berubah).';

            catatLog(
                $this->db,
                'Pesanan',
                'Edit Pesanan',
                $kode,
                $keterangan
            );

            $folderBefore = realpath(
                dirname(__DIR__, 2) . '/public/uploads/pesanan/before'
            );

            $folderAfter = realpath(
                dirname(__DIR__, 2) . '/public/uploads/pesanan/after'
            );

            foreach (array_unique($fotoUntukDihapus) as $foto) {
                if (!is_string($foto)) {
                    continue;
                }

                if (str_starts_with($foto, 'uploads/pesanan/before/')) {
                    $folderUpload = $folderBefore;
                } elseif (str_starts_with($foto, 'uploads/pesanan/after/')) {
                    $folderUpload = $folderAfter;
                } else {
                    continue;
                }

                if ($folderUpload === false) {
                    continue;
                }

                $namaFile = basename($foto);
                $pathFile = $folderUpload . DIRECTORY_SEPARATOR . $namaFile;

                if (is_file($pathFile) && !unlink($pathFile)) {
                    error_log('Gagal menghapus foto lama: ' . $pathFile);
                }
            }

            $_SESSION['success'] = 'Pesanan berhasil diperbarui.';
            header('Location: ' . $urlKembali);
            exit;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            foreach ($uploadedFiles as $file) {
                if (is_file($file)) {
                    unlink($file);
                }
            }

            error_log(
                'simpanEditPesanan: ' . $e->getMessage()
                    . ' | ' . $e->getFile()
                    . ':' . $e->getLine()
            );

            $pesanAman = $e instanceof RuntimeException && !($e instanceof PDOException)
                ? $e->getMessage()
                : 'Pesanan belum berhasil diperbarui. Silakan coba lagi.';
            $this->redirectWithPesananError($pesanAman, $urlEdit);
        }
    }


    public function detail(): void
    {
        if (!isset($_SESSION['id_pegawai'])) {
            header('Location: /login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            header('Location: /pesanan');
            exit;
        }

        $idPesanan = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$idPesanan || $idPesanan < 1) {
            header('Location: /pesanan');
            exit;
        }

        try {
            $sql = "
                SELECT
                    p.id_pesanan,
                    p.kode_pesanan,
                    p.tanggal_masuk,
                    p.tanggal_selesai,
                    p.status,
                    p.status_bayar,
                    p.metode_bayar,
                    p.total_bayar,
                    p.catatan AS catatan_pesanan,
                    c.nama AS nama_customer,
                    c.no_hp,
                    d.alamat_lokasi,
                    (
                    SELECT MAX(
                        p.tanggal_masuk
                        + (
                            CASE
                                -- Express memiliki prioritas tertinggi
                                WHEN EXISTS (
                                    SELECT 1
                                    FROM detail_treatment_tambahan dtt
                                    JOIN treatment_tambahan tt
                                        ON tt.id_treatment_tambahan = dtt.id_treatment_tambahan
                                    WHERE dtt.id_detail_pesanan = dp2.id_detail_pesanan
                                    AND tt.nama_treatment = 'Express'
                                )
                                THEN (
                                    SELECT MAX(
                                        COALESCE(tt.estimasi_max_hari, tt.estimasi_min_hari, 0)
                                    )
                                    FROM detail_treatment_tambahan dtt
                                    JOIN treatment_tambahan tt
                                        ON tt.id_treatment_tambahan = dtt.id_treatment_tambahan
                                    WHERE dtt.id_detail_pesanan = dp2.id_detail_pesanan
                                    AND tt.nama_treatment = 'Express'
                                )

                                -- Prioritas menjadi pilihan kedua
                                WHEN EXISTS (
                                    SELECT 1
                                    FROM detail_treatment_tambahan dtt
                                    JOIN treatment_tambahan tt
                                        ON tt.id_treatment_tambahan = dtt.id_treatment_tambahan
                                    WHERE dtt.id_detail_pesanan = dp2.id_detail_pesanan
                                    AND tt.nama_treatment = 'Prioritas'
                                )
                                THEN (
                                    SELECT MAX(
                                        COALESCE(tt.estimasi_max_hari, tt.estimasi_min_hari, 0)
                                    )
                                    FROM detail_treatment_tambahan dtt
                                    JOIN treatment_tambahan tt
                                        ON tt.id_treatment_tambahan = dtt.id_treatment_tambahan
                                    WHERE dtt.id_detail_pesanan = dp2.id_detail_pesanan
                                    AND tt.nama_treatment = 'Prioritas'
                                )

                                -- Jika tidak ada Express/Prioritas,
                                -- ambil estimasi paling lama dari layanan/paket dan extra treatment
                                ELSE GREATEST(
                                    COALESCE(
                                        l2.estimasi_max_hari,
                                        l2.estimasi_min_hari,
                                        pk.estimasi_max_hari,
                                        pk.estimasi_min_hari,
                                        0
                                    ),
                                    COALESCE(
                                        (
                                            SELECT MAX(
                                                COALESCE(
                                                    tt.estimasi_max_hari,
                                                    tt.estimasi_min_hari,
                                                    0
                                                )
                                            )
                                            FROM detail_treatment_tambahan dtt
                                            JOIN treatment_tambahan tt
                                                ON tt.id_treatment_tambahan = dtt.id_treatment_tambahan
                                            WHERE dtt.id_detail_pesanan = dp2.id_detail_pesanan
                                        ),
                                        0
                                    )
                                )
                            END
                        )
                    )
                    FROM detail_pesanan dp2
                    LEFT JOIN layanan l2
                        ON l2.id_layanan = dp2.id_layanan
                    LEFT JOIN paket pk
                        ON pk.id_paket = dp2.id_paket
                    WHERE dp2.id_pesanan = p.id_pesanan
                ) AS estimasi_selesai
                FROM pesanan p
                JOIN customer c
                    ON c.id_customer = p.id_customer
                LEFT JOIN drop_point d
                    ON d.id_drop_point = p.id_drop_point
                WHERE p.id_pesanan = :id
                LIMIT 1
            ";

            $stmt = $this->db->prepare($sql);
            $stmt->execute(['id' => $idPesanan]);
            $pesanan = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$pesanan) {
                http_response_code(404);
                echo json_encode(['success' => false, 'message' => 'Pesanan tidak ditemukan.']);
                return;
            }

            $detailBarang = $this->detailPesananModel->getBarangByPesananId($idPesanan);

            $pesanan;
            $detailBarang;

            require_once __DIR__ . '/../views/pesanan/detail_pesanan.php';
        } catch (\Throwable $e) {
            error_log('Detail pesanan error: ' . $e->getMessage());
            $this->redirectWithPesananError('Detail pesanan belum dapat dimuat. Silakan coba lagi.', '/pesanan');
        }
    }

    public function invoice(): void
    {
        if (!isset($_SESSION['id_pegawai'])) {
            header('Location: /login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            header('Location: /pesanan');
            exit;
        }

        $idPesanan = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$idPesanan || $idPesanan < 1) {
            header('Location: /pesanan');
            exit;
        }

        try {
            $sql = "
                SELECT
                    p.id_pesanan,
                    p.kode_pesanan,
                    p.tanggal_masuk,
                    p.tanggal_selesai,
                    p.status,
                    p.status_bayar,
                    p.metode_bayar,
                    p.total_bayar,
                    p.catatan AS catatan_pesanan,
                    c.nama AS nama_customer,
                    c.no_hp,
                    d.alamat_lokasi,
                    pegawai.nama AS nama_pegawai,
                    (
                    SELECT MAX(
                        p.tanggal_masuk
                        + (
                            CASE
                                -- Express memiliki prioritas tertinggi
                                WHEN EXISTS (
                                    SELECT 1
                                    FROM detail_treatment_tambahan dtt
                                    JOIN treatment_tambahan tt
                                        ON tt.id_treatment_tambahan = dtt.id_treatment_tambahan
                                    WHERE dtt.id_detail_pesanan = dp2.id_detail_pesanan
                                    AND tt.nama_treatment = 'Express'
                                )
                                THEN (
                                    SELECT MAX(
                                        COALESCE(tt.estimasi_max_hari, tt.estimasi_min_hari, 0)
                                    )
                                    FROM detail_treatment_tambahan dtt
                                    JOIN treatment_tambahan tt
                                        ON tt.id_treatment_tambahan = dtt.id_treatment_tambahan
                                    WHERE dtt.id_detail_pesanan = dp2.id_detail_pesanan
                                    AND tt.nama_treatment = 'Express'
                                )

                                -- Prioritas menjadi pilihan kedua
                                WHEN EXISTS (
                                    SELECT 1
                                    FROM detail_treatment_tambahan dtt
                                    JOIN treatment_tambahan tt
                                        ON tt.id_treatment_tambahan = dtt.id_treatment_tambahan
                                    WHERE dtt.id_detail_pesanan = dp2.id_detail_pesanan
                                    AND tt.nama_treatment = 'Prioritas'
                                )
                                THEN (
                                    SELECT MAX(
                                        COALESCE(tt.estimasi_max_hari, tt.estimasi_min_hari, 0)
                                    )
                                    FROM detail_treatment_tambahan dtt
                                    JOIN treatment_tambahan tt
                                        ON tt.id_treatment_tambahan = dtt.id_treatment_tambahan
                                    WHERE dtt.id_detail_pesanan = dp2.id_detail_pesanan
                                    AND tt.nama_treatment = 'Prioritas'
                                )

                                -- Jika tidak ada Express/Prioritas,
                                -- ambil estimasi paling lama dari layanan/paket dan extra treatment
                                ELSE GREATEST(
                                    COALESCE(
                                        l2.estimasi_max_hari,
                                        l2.estimasi_min_hari,
                                        pk.estimasi_max_hari,
                                        pk.estimasi_min_hari,
                                        0
                                    ),
                                    COALESCE(
                                        (
                                            SELECT MAX(
                                                COALESCE(
                                                    tt.estimasi_max_hari,
                                                    tt.estimasi_min_hari,
                                                    0
                                                )
                                            )
                                            FROM detail_treatment_tambahan dtt
                                            JOIN treatment_tambahan tt
                                                ON tt.id_treatment_tambahan = dtt.id_treatment_tambahan
                                            WHERE dtt.id_detail_pesanan = dp2.id_detail_pesanan
                                        ),
                                        0
                                    )
                                )
                            END
                        )
                    )
                    FROM detail_pesanan dp2
                    LEFT JOIN layanan l2
                        ON l2.id_layanan = dp2.id_layanan
                    LEFT JOIN paket pk
                        ON pk.id_paket = dp2.id_paket
                    WHERE dp2.id_pesanan = p.id_pesanan
                ) AS estimasi_selesai
                FROM pesanan p
                JOIN customer c
                    ON c.id_customer = p.id_customer
                LEFT JOIN pegawai
                    ON pegawai.id_pegawai = p.id_pegawai
                LEFT JOIN drop_point d
                    ON d.id_drop_point = p.id_drop_point
                WHERE p.id_pesanan = :id
                LIMIT 1
            ";

            $stmt = $this->db->prepare($sql);
            $stmt->execute(['id' => $idPesanan]);

            $pesanan = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$pesanan) {
                $this->redirectWithPesananError('Pesanan tidak ditemukan.', '/pesanan');
            }

            $barang = $this->detailPesananModel->getBarangByPesananId($idPesanan);

            $sqlDropPoint = "
            SELECT id_drop_point, alamat_lokasi
            FROM drop_point
            ORDER BY alamat_lokasi
            ";

            $stmtDropPoint = $this->db->query($sqlDropPoint);
            $dropPoints = $stmtDropPoint->fetchAll(PDO::FETCH_ASSOC);

            require_once __DIR__ . '/../views/pesanan/invoice.php';
        } catch (\Throwable $e) {
            error_log('Invoice pesanan gagal dimuat: ' . $e->getMessage());
            $this->redirectWithPesananError('Invoice belum dapat dimuat. Silakan coba lagi.', '/pesanan');
        }
    }

    public function updateStatus(): void
    {
        header('Content-Type: application/json; charset=utf-8');

        if (!isset($_SESSION['id_pegawai'])) {
            http_response_code(401);
            echo json_encode([
                'success' => false,
                'message' => 'Silakan login kembali.'
            ]);
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode([
                'success' => false,
                'message' => 'Metode tidak diizinkan.'
            ]);
            return;
        }

        $data = json_decode(file_get_contents('php://input'), true);

        if (!is_array($data)) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Data permintaan tidak valid.'
            ]);
            return;
        }

        $csrfToken = $data['csrf_token'] ?? '';

        if (
            empty($_SESSION['csrf_token']) ||
            !is_string($csrfToken) ||
            !hash_equals($_SESSION['csrf_token'], $csrfToken)
        ) {
            http_response_code(403);
            echo json_encode([
                'success' => false,
                'message' => 'Token keamanan tidak valid.'
            ]);
            return;
        }

        $idPesanan = filter_var(
            $data['id_pesanan'] ?? null,
            FILTER_VALIDATE_INT
        );

        $status = $data['status'] ?? '';

        if (
            $idPesanan === false ||
            $idPesanan === null ||
            $idPesanan < 1 ||
            !is_string($status) ||
            !in_array($status, ['Menunggu', 'Diproses', 'Selesai', 'Diambil'], true)
        ) {
            http_response_code(422);
            echo json_encode([
                'success' => false,
                'message' => 'ID pesanan atau status tidak valid.'
            ]);
            return;
        }

        try {
            $this->db->beginTransaction();
            $stmtStatusLama = $this->db->prepare(
                'SELECT status, tanggal_selesai FROM pesanan WHERE id_pesanan = :id FOR UPDATE'
            );
            $stmtStatusLama->execute(['id' => $idPesanan]);
            $pesananLama = $stmtStatusLama->fetch(PDO::FETCH_ASSOC);

            if (!$pesananLama) {
                $this->db->rollBack();
                http_response_code(404);
                echo json_encode(['success' => false, 'message' => 'Pesanan tidak ditemukan.']);
                return;
            }

            $urutanStatus = ['Menunggu' => 0, 'Diproses' => 1, 'Selesai' => 2, 'Diambil' => 3];
            $statusLama = $pesananLama['status'];
            if (
                !array_key_exists($statusLama, $urutanStatus) ||
                abs($urutanStatus[$status] - $urutanStatus[$statusLama]) > 1
            ) {
                $this->db->rollBack();
                http_response_code(422);
                echo json_encode([
                    'success' => false,
                    'message' => 'Status hanya dapat berpindah satu tahap: Menunggu, Diproses, Selesai, lalu Diambil.'
                ]);
                return;
            }

            if (in_array($status, ['Selesai', 'Diambil'], true)) {
                $stmtFoto = $this->db->prepare(
                    'SELECT
                        COUNT(*) AS total_barang,
                        COUNT(*) FILTER (
                            WHERE foto_sesudah IS NOT NULL
                            AND BTRIM(foto_sesudah) <> \'\'
                        ) AS total_foto_sesudah
                     FROM detail_pesanan
                     WHERE id_pesanan = :id'
                );
                $stmtFoto->execute(['id' => $idPesanan]);
                $foto = $stmtFoto->fetch(PDO::FETCH_ASSOC);

                if (
                    (int) $foto['total_barang'] === 0 ||
                    (int) $foto['total_barang'] !== (int) $foto['total_foto_sesudah']
                ) {
                    $this->db->rollBack();
                    http_response_code(422);
                    echo json_encode([
                        'success' => false,
                        'message' => 'Status tidak dapat diubah menjadi ' . $status . '. Pastikan foto after semua barang sudah diunggah.'
                    ]);
                    return;
                }
            }

            $stmt = $this->db->prepare(
                'UPDATE pesanan
             SET status = :status,
                 tanggal_selesai = CASE
                     WHEN :status_selesai = \'Selesai\' THEN
                         CASE WHEN status <> \'Selesai\' THEN CURRENT_DATE ELSE COALESCE(tanggal_selesai, CURRENT_DATE) END
                     WHEN :status_selesai IN (\'Menunggu\', \'Diproses\') THEN NULL
                     ELSE tanggal_selesai
                 END
             WHERE id_pesanan = :id'
            );

            $stmt->execute([
                'status' => $status,
                'status_selesai' => $status,
                'id' => $idPesanan
            ]);

            $this->db->commit();

            if ($stmt->rowCount() === 0) {
                $cek = $this->db->prepare(
                    'SELECT 1 FROM pesanan WHERE id_pesanan = :id'
                );

                $cek->execute(['id' => $idPesanan]);

                if (!$cek->fetchColumn()) {
                    http_response_code(404);
                    echo json_encode([
                        'success' => false,
                        'message' => 'Pesanan tidak ditemukan.'
                    ]);
                    return;
                }
            }

            $stmtTanggalSelesai = $this->db->prepare(
                'SELECT tanggal_selesai FROM pesanan WHERE id_pesanan = :id'
            );
            $stmtTanggalSelesai->execute(['id' => $idPesanan]);
            $tanggalSelesai = $stmtTanggalSelesai->fetchColumn();

            $kode = ambilKodePesanan($this->db, (int) $idPesanan);

            catatLog(
                $this->db,
                'Pesanan',
                'Update Status Pengerjaan',
                $kode,
                'Mengubah status pesanan ' . $kode . ' menjadi "' . $status . '".'
            );

            echo json_encode([
                'success' => true,
                'message' => 'Status berhasil diperbarui.',
                'status' => $status,
                'tanggal_selesai' => $tanggalSelesai ?: null
            ]);
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            error_log('updateStatus: ' . $e->getMessage());

            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Gagal memperbarui status pesanan.'
            ]);
        }
    }

    public function updateFoto(): void
    {
        header('Content-Type: application/json; charset=utf-8');

        if (empty($_SESSION['id_pegawai'])) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Silakan login kembali.']);
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Metode tidak diizinkan.']);
            return;
        }

        if (
            empty($_SESSION['csrf_token']) ||
            !is_string($_POST['csrf_token'] ?? null) ||
            !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
        ) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.']);
            return;
        }

        $idPesanan = filter_var($_POST['id_pesanan'] ?? null, FILTER_VALIDATE_INT);
        $idDetail = filter_var($_POST['id_detail_pesanan'] ?? null, FILTER_VALIDATE_INT);
        $jenis = $_POST['jenis'] ?? '';
        $file = $_FILES['foto'] ?? null;

        if (
            !$idPesanan || $idPesanan < 1 ||
            !$idDetail || $idDetail < 1 ||
            !in_array($jenis, ['before', 'after'], true) ||
            !is_array($file)
        ) {
            http_response_code(422);
            echo json_encode(['success' => false, 'message' => 'Data foto tidak valid.']);
            return;
        }

        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            http_response_code(422);
            echo json_encode(['success' => false, 'message' => 'Foto gagal diterima. Pastikan ukuran file maksimal 5 MB.']);
            return;
        }

        $ukuran = (int) ($file['size'] ?? 0);
        if ($ukuran < 1 || $ukuran > 5 * 1024 * 1024 || !is_uploaded_file($file['tmp_name'] ?? '')) {
            http_response_code(422);
            echo json_encode(['success' => false, 'message' => 'Foto tidak valid atau melebihi batas 5 MB.']);
            return;
        }

        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        $extensions = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];
        if (!isset($extensions[$mime])) {
            http_response_code(422);
            echo json_encode(['success' => false, 'message' => 'Format foto harus JPG, PNG, atau WEBP.']);
            return;
        }

        $folderRelatif = 'uploads/pesanan/' . $jenis;
        $folderAbsolut = dirname(__DIR__, 2) . '/public/' . $folderRelatif;
        $pathBaru = null;
        $perubahanTersimpan = false;
        $kolomFoto = $jenis === 'before' ? 'foto_before' : 'foto_sesudah';

        try {
            $this->db->beginTransaction();

            $stmtPesanan = $this->db->prepare(
                'SELECT id_pesanan FROM pesanan WHERE id_pesanan = :id FOR UPDATE'
            );
            $stmtPesanan->execute(['id' => $idPesanan]);
            if (!$stmtPesanan->fetchColumn()) {
                $this->db->rollBack();
                http_response_code(404);
                echo json_encode(['success' => false, 'message' => 'Pesanan tidak ditemukan.']);
                return;
            }

            $stmtDetail = $this->db->prepare(
                "SELECT {$kolomFoto} FROM detail_pesanan WHERE id_detail_pesanan = :detail AND id_pesanan = :pesanan FOR UPDATE"
            );
            $stmtDetail->execute(['detail' => $idDetail, 'pesanan' => $idPesanan]);
            $fotoSaatIni = $stmtDetail->fetchColumn();
            if ($fotoSaatIni === false) {
                $this->db->rollBack();
                http_response_code(404);
                echo json_encode(['success' => false, 'message' => 'Barang pada pesanan tidak ditemukan.']);
                return;
            }

            if (!is_dir($folderAbsolut) && !mkdir($folderAbsolut, 0755, true) && !is_dir($folderAbsolut)) {
                throw new RuntimeException('Folder upload tidak dapat disiapkan.');
            }

            $namaFile = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
            $tujuanAbsolut = $folderAbsolut . DIRECTORY_SEPARATOR . $namaFile;
            if (!move_uploaded_file($file['tmp_name'], $tujuanAbsolut)) {
                throw new RuntimeException('Foto tidak dapat disimpan.');
            }
            $pathBaru = $folderRelatif . '/' . $namaFile;

            $stmtUpdate = $this->db->prepare(
                "UPDATE detail_pesanan SET {$kolomFoto} = :path WHERE id_detail_pesanan = :detail AND id_pesanan = :pesanan"
            );
            $stmtUpdate->execute(['path' => $pathBaru, 'detail' => $idDetail, 'pesanan' => $idPesanan]);
            $this->db->commit();
            $perubahanTersimpan = true;

            if (is_string($fotoSaatIni) && str_starts_with($fotoSaatIni, $folderRelatif . '/')) {
                $pathLamaAbsolut = $folderAbsolut . DIRECTORY_SEPARATOR . basename($fotoSaatIni);
                if (is_file($pathLamaAbsolut) && !unlink($pathLamaAbsolut)) {
                    error_log('Gagal menghapus foto pesanan lama: ' . $pathLamaAbsolut);
                }
            }

            $kode = ambilKodePesanan($this->db, (int) $idPesanan);
            catatLog(
                $this->db,
                'Pesanan',
                'Ganti Foto ' . strtoupper($jenis),
                $kode,
                'Mengganti foto ' . strtoupper($jenis) . ' barang pada pesanan ' . $kode . '.'
            );

            echo json_encode([
                'success' => true,
                'message' => 'Foto ' . strtoupper($jenis) . ' berhasil diperbarui.',
                'path' => $pathBaru,
                'jenis' => $jenis,
                'id_detail_pesanan' => (int) $idDetail,
            ]);
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            if (!$perubahanTersimpan && is_string($pathBaru)) {
                $fileBaru = $folderAbsolut . DIRECTORY_SEPARATOR . basename($pathBaru);
                if (is_file($fileBaru)) {
                    unlink($fileBaru);
                }
            }
            error_log('updateFotoPesanan: ' . $e->getMessage());
            if ($perubahanTersimpan) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Foto berhasil diperbarui.',
                    'path' => $pathBaru,
                    'jenis' => $jenis,
                    'id_detail_pesanan' => (int) $idDetail,
                ]);
                return;
            }
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Foto belum berhasil diperbarui. Silakan coba lagi.']);
        }
    }

    public function hapus(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (empty($_SESSION['id_pegawai'])) {
            header('Location: /login');
            exit;
        }

        if (($_SESSION['role'] ?? '') !== 'superadmin') {
            $this->redirectWithPesananError('Akun Anda tidak memiliki izin untuk menghapus pesanan.', '/pesanan');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirectWithPesananError('Permintaan tidak dapat diproses. Silakan coba kembali.', '/pesanan');
        }

        if (
            empty($_SESSION['csrf_token']) ||
            !is_string($_POST['csrf_token'] ?? null) ||
            !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
        ) {
            $this->redirectWithPesananError('Sesi halaman sudah berakhir. Muat ulang halaman lalu coba lagi.', '/pesanan');
        }

        $idPesanan = filter_var(
            $_POST['id_pesanan'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$idPesanan || $idPesanan < 1) {
            $this->redirectWithPesananError('Pesanan tidak valid dan tidak dapat dihapus.', '/pesanan');
        }

        try {
            $stmtFoto = $this->db->prepare(
                'SELECT foto_before, foto_sesudah
                FROM detail_pesanan
                WHERE id_pesanan = :id_pesanan'
            );

            $stmtFoto->execute([
                ':id_pesanan' => $idPesanan
            ]);

            $daftarFoto = $stmtFoto->fetchAll(PDO::FETCH_ASSOC);

            $fotoUntukDihapus = [];

            foreach ($daftarFoto as $foto) {
                if (!empty($foto['foto_before'])) {
                    $fotoUntukDihapus[] = $foto['foto_before'];
                }

                if (!empty($foto['foto_sesudah'])) {
                    $fotoUntukDihapus[] = $foto['foto_sesudah'];
                }
            }

            $kode = ambilKodePesanan($this->db, (int) $idPesanan);

            $stmt = $this->db->prepare(
                'DELETE FROM pesanan
                WHERE id_pesanan = :id_pesanan'
            );

            $stmt->execute([
                ':id_pesanan' => $idPesanan
            ]);

            if ($stmt->rowCount() === 0) {
                $this->redirectWithPesananError('Pesanan tidak ditemukan atau sudah dihapus.', '/pesanan');
            }

            catatLog(
                $this->db,
                'Pesanan',
                'Hapus Pesanan',
                $kode,
                'Menghapus pesanan ' . $kode . ' beserta seluruh detail dan fotonya.'
            );

            $folderBefore = realpath(
                dirname(__DIR__, 2) . '/public/uploads/pesanan/before'
            );

            $folderAfter = realpath(
                dirname(__DIR__, 2) . '/public/uploads/pesanan/after'
            );

            foreach (array_unique($fotoUntukDihapus) as $foto) {
                if (!is_string($foto)) {
                    continue;
                }

                if (str_starts_with($foto, 'uploads/pesanan/before/')) {
                    $folderUpload = $folderBefore;
                } elseif (str_starts_with($foto, 'uploads/pesanan/after/')) {
                    $folderUpload = $folderAfter;
                } else {
                    continue;
                }

                if ($folderUpload === false) {
                    continue;
                }

                $namaFile = basename($foto);
                $pathFile = $folderUpload . DIRECTORY_SEPARATOR . $namaFile;

                if (is_file($pathFile) && !unlink($pathFile)) {
                    error_log('Gagal menghapus foto lama: ' . $pathFile);
                }
            }

            $_SESSION['success'] = 'Pesanan berhasil dihapus';
            header('Location: /pesanan');
            exit;
        } catch (Throwable $e) {
            error_log('Gagal menghapus pesanan: ' . $e->getMessage());
            $this->redirectWithPesananError('Pesanan belum berhasil dihapus. Silakan coba lagi.', '/pesanan');
        }
    }

    public function detailData(): void
    {
        header('Content-Type: application/json; charset=utf-8');

        if (!isset($_SESSION['id_pegawai'])) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Silakan login kembali.']);
            return;
        }

        $idPesanan = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$idPesanan || $idPesanan < 1) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'ID pesanan tidak valid.']);
            return;
        }

        try {
            $sql = "
                SELECT
                    p.id_pesanan,
                    p.kode_pesanan,
                    p.tanggal_masuk,
                    p.tanggal_selesai,
                    p.status,
                    p.status_bayar,
                    p.metode_bayar,
                    p.total_bayar,
                    p.catatan AS catatan_pesanan,
                    c.nama AS nama_customer,
                    c.no_hp,
                    d.alamat_lokasi,
                    (
                    SELECT MAX(
                        p.tanggal_masuk
                        + (
                            CASE
                                -- Express memiliki prioritas tertinggi
                                WHEN EXISTS (
                                    SELECT 1
                                    FROM detail_treatment_tambahan dtt
                                    JOIN treatment_tambahan tt
                                        ON tt.id_treatment_tambahan = dtt.id_treatment_tambahan
                                    WHERE dtt.id_detail_pesanan = dp2.id_detail_pesanan
                                    AND tt.nama_treatment = 'Express'
                                )
                                THEN (
                                    SELECT MAX(
                                        COALESCE(tt.estimasi_max_hari, tt.estimasi_min_hari, 0)
                                    )
                                    FROM detail_treatment_tambahan dtt
                                    JOIN treatment_tambahan tt
                                        ON tt.id_treatment_tambahan = dtt.id_treatment_tambahan
                                    WHERE dtt.id_detail_pesanan = dp2.id_detail_pesanan
                                    AND tt.nama_treatment = 'Express'
                                )

                                -- Prioritas menjadi pilihan kedua
                                WHEN EXISTS (
                                    SELECT 1
                                    FROM detail_treatment_tambahan dtt
                                    JOIN treatment_tambahan tt
                                        ON tt.id_treatment_tambahan = dtt.id_treatment_tambahan
                                    WHERE dtt.id_detail_pesanan = dp2.id_detail_pesanan
                                    AND tt.nama_treatment = 'Prioritas'
                                )
                                THEN (
                                    SELECT MAX(
                                        COALESCE(tt.estimasi_max_hari, tt.estimasi_min_hari, 0)
                                    )
                                    FROM detail_treatment_tambahan dtt
                                    JOIN treatment_tambahan tt
                                        ON tt.id_treatment_tambahan = dtt.id_treatment_tambahan
                                    WHERE dtt.id_detail_pesanan = dp2.id_detail_pesanan
                                    AND tt.nama_treatment = 'Prioritas'
                                )

                                -- Jika tidak ada Express/Prioritas,
                                -- ambil estimasi paling lama dari layanan/paket dan extra treatment
                                ELSE GREATEST(
                                    COALESCE(
                                        l2.estimasi_max_hari,
                                        l2.estimasi_min_hari,
                                        pk.estimasi_max_hari,
                                        pk.estimasi_min_hari,
                                        0
                                    ),
                                    COALESCE(
                                        (
                                            SELECT MAX(
                                                COALESCE(
                                                    tt.estimasi_max_hari,
                                                    tt.estimasi_min_hari,
                                                    0
                                                )
                                            )
                                            FROM detail_treatment_tambahan dtt
                                            JOIN treatment_tambahan tt
                                                ON tt.id_treatment_tambahan = dtt.id_treatment_tambahan
                                            WHERE dtt.id_detail_pesanan = dp2.id_detail_pesanan
                                        ),
                                        0
                                    )
                                )
                            END
                        )
                    )
                    FROM detail_pesanan dp2
                    LEFT JOIN layanan l2
                        ON l2.id_layanan = dp2.id_layanan
                    LEFT JOIN paket pk
                        ON pk.id_paket = dp2.id_paket
                    WHERE dp2.id_pesanan = p.id_pesanan
                ) AS estimasi_selesai
                FROM pesanan p
                JOIN customer c
                    ON c.id_customer = p.id_customer
                LEFT JOIN drop_point d
                    ON d.id_drop_point = p.id_drop_point
                WHERE p.id_pesanan = :id
                LIMIT 1
            ";

            $stmt = $this->db->prepare($sql);
            $stmt->execute(['id' => $idPesanan]);
            $pesanan = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$pesanan) {
                http_response_code(404);
                echo json_encode(['success' => false, 'message' => 'Pesanan tidak ditemukan.']);
                return;
            }

            $detailBarang = $this->detailPesananModel->getBarangByPesananId($idPesanan);

            echo json_encode([
                'success' => true,
                'pesanan' => $pesanan,
                'barang' => $detailBarang
            ]);
        } catch (\Throwable $e) {
            error_log('Detail pesanan error: ' . $e->getMessage());

            http_response_code(500);
            header('Content-Type: application/json; charset=utf-8');

            echo json_encode([
                'success' => false,
                'message' => 'Detail pesanan belum dapat dimuat. Silakan coba lagi.'
            ]);

            exit;
        }
    }

    private function loadOrderReferences(
        array $layananIds,
        array $tipeLayanan,
        array $speed,
        array $treatments
    ): array {
        $idsLayanan = [];
        $idsPaket = [];
        $idsTreatment = [];

        foreach ($layananIds as $formId => $referensiId) {
            $referensiId = (int) $referensiId;
            if ($referensiId > 0 && ($tipeLayanan[$formId] ?? '') === 'layanan') {
                $idsLayanan[] = $referensiId;
            } elseif ($referensiId > 0 && ($tipeLayanan[$formId] ?? '') === 'package') {
                $idsPaket[] = $referensiId;
            }

            $speedId = $speed[$formId] ?? 'reguler';
            if ($speedId !== 'reguler' && ctype_digit((string) $speedId) && (int) $speedId > 0) {
                $idsTreatment[] = (int) $speedId;
            }

            foreach (($treatments[$formId] ?? []) as $treatmentId) {
                if (is_scalar($treatmentId) && ctype_digit((string) $treatmentId) && (int) $treatmentId > 0) {
                    $idsTreatment[] = (int) $treatmentId;
                }
            }
        }

        $fetchMap = function (string $table, string $idColumn, array $ids, string $selectColumns): array {
            $ids = array_values(array_unique($ids));
            if ($ids === []) {
                return [];
            }

            $placeholders = implode(', ', array_fill(0, count($ids), '?'));
            $stmt = $this->db->prepare(
                "SELECT {$selectColumns} FROM {$table} WHERE {$idColumn} IN ({$placeholders})"
            );
            $stmt->execute($ids);

            $rows = [];
            foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
                $rows[(int) $row[$idColumn]] = $row;
            }

            return $rows;
        };

        return [
            'layanan' => $fetchMap('layanan', 'id_layanan', $idsLayanan, 'id_layanan, harga_min'),
            'paket' => $fetchMap('paket', 'id_paket', $idsPaket, 'id_paket, harga'),
            'treatment' => $fetchMap(
                'treatment_tambahan',
                'id_treatment_tambahan',
                $idsTreatment,
                'id_treatment_tambahan, nama_treatment, harga_min, harga_max, harga_manual'
            ),
        ];
    }

    private function redirectWithPesananError(string $message, string $location): void
    {
        $_SESSION['error'] = $message;
        header('Location: ' . $location);
        exit;
    }

    private function resolveHargaTreatment(array $row, $hargaInput): int
    {
        $hargaMin = (int) $row['harga_min'];
        $isManual = in_array($row['harga_manual'] ?? false, [true, 't', '1', 1], true);

        if (!$isManual) {
            return $hargaMin;
        }

        $raw = is_scalar($hargaInput) ? trim((string) $hargaInput) : '';

        if ($raw === '') {
            throw new RuntimeException('Harga ' . $row['nama_treatment'] . ' wajib diisi.');
        }

        if (!preg_match('/^(?:\d+|\d{1,3}(?:,\d{3})+)$/', $raw)) {
            throw new RuntimeException('Harga ' . $row['nama_treatment'] . ' hanya boleh berisi angka.');
        }

        $harga = (int) str_replace(',', '', $raw);
        $hargaMax = $row['harga_max'] !== null ? (int) $row['harga_max'] : null;

        if ($harga < $hargaMin || ($hargaMax !== null && $harga > $hargaMax)) {
            throw new RuntimeException('Harga ' . $row['nama_treatment'] . ' di luar rentang yang diizinkan.');
        }

        return $harga;
    }

    public function aktivitasPesanan(): void
    {
        if (!isset($_SESSION['id_pegawai'])) {
            header('Location: /login');
            exit;
        }

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id || $id <= 0) {
            header('Location: /pesanan');
            exit;
        }

        $perPage = 10;
        $totalLogs = $this->logModel->countLogsByPesananId($id);
        $totalPages = max(1, (int) ceil($totalLogs / $perPage));
        $currentPage = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT, [
            'options' => ['default' => 1, 'min_range' => 1],
        ]);
        $currentPage = min($currentPage, $totalPages);
        $logs = $this->logModel->getAllLogsById($perPage, $id, ($currentPage - 1) * $perPage);

        require_once __DIR__ . '/../views/pesanan/aktivitas_pesanan.php';
    }
}

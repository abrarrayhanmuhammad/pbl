<?php
$page_title = 'Detail Pesanan ' . $pesanan['kode_pesanan'] . ' - KickDropShoe';
$current_page = 'detail_pesanan';
$detailSemuaFotoAfter = !empty($detailBarang) && array_reduce(
    $detailBarang,
    static fn(bool $lengkap, array $item): bool => $lengkap && !empty($item['foto_sesudah']),
    true
);
require_once __DIR__ . '/../layouts/header.php';
?>
<div class="app-viewport flex overflow-hidden bg-brand-slateBg">
    <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

    <main class="app-main-scroll flex-1 flex flex-col h-full overflow-y-auto">
        <?php
        $header_title = 'Detail Pesanan ' . htmlspecialchars($pesanan['kode_pesanan']);
        $header_subtitle = htmlspecialchars($pesanan['nama_customer']) . ' • ' . htmlspecialchars($pesanan['no_hp']);
        require_once __DIR__ . '/../layouts/topbar.php';
        ?>

        <div class="app-page-content p-4 md:p-8 max-w-5xl mx-auto w-full space-y-6 pb-36 lg:pb-8">
            <!-- Navigation Back & Quick Action Buttons -->
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                <a href="/pesanan" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-700 hover:text-slate-900 hover:bg-slate-50 transition shadow-sm">
                    <i class="fas fa-arrow-left"></i> Kembali ke Daftar Pesanan
                </a>
                <div class="flex items-center gap-2.5 w-full sm:w-auto">
                    <a href="/pesanan/aktivitas?id=<?= htmlspecialchars($pesanan['id_pesanan']) ?>" id="aktivitas-link" class="px-4 py-2 bg-yellow-50 hover:bg-yellow-100 text-yellow-600 rounded-xl text-xs font-extrabold transition flex items-center gap-2">
                        <i class="fas fa-edit"></i> Aktivitas Pesanan
                    </a>
                     <a href="/pesanan/edit?id=<?= htmlspecialchars($pesanan['id_pesanan']) ?>" id="detail-edit-link" class="px-4 py-2 bg-blue-50 hover:bg-blue-100 text-blue-600 rounded-xl text-xs font-extrabold transition flex items-center gap-2">
                        <i class="fas fa-edit"></i> Edit Pesanan
                    </a>
                    <?php if ($user_role === 'superadmin'): ?>
                        <?php
                        $pesananAda = !empty($pesanan) && !empty($pesanan['id_pesanan']);
                        ?>
                        <form action="/pesanan/hapus" method="POST" id="form-hapus-pesanan">
                            <input type="hidden" name="id_pesanan" value="<?= $pesananAda ? (int) $pesanan['id_pesanan'] : '' ?>">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

                            <button type="submit" class="px-4 py-2 bg-red-50 hover:bg-red-100 text-red-600 rounded-xl text-xs font-extrabold transition flex items-center gap-2" <?= !$pesananAda ? 'disabled' : '' ?>>
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Customer Info & Status Pengerjaan Card -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 md:gap-6">
                <!-- Info Pelanggan -->
                <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-3.5 text-xs font-medium">
                    <h3 class="text-xs font-extrabold text-slate-800 uppercase tracking-wider mb-2 flex items-center gap-2">
                        <i class="fas fa-user-circle text-slate-400 text-sm"></i> Informasi Pelanggan
                    </h3>
                    <div class="flex justify-between py-1 border-b border-slate-100"><span class="text-slate-400">Nama Pelanggan:</span><span class="font-extrabold text-slate-900"><?= htmlspecialchars($pesanan['nama_customer']) ?></span></div>
                    <div class="flex justify-between py-1 border-b border-slate-100"><span class="text-slate-400">No WhatsApp:</span><span class="font-bold text-slate-800"><?= htmlspecialchars($pesanan['no_hp']) ?></span></div>
                    <div class="flex justify-between py-1 border-b border-slate-100"><span class="text-slate-400">Drop Point:</span><span class="font-bold text-slate-800"><?= htmlspecialchars($pesanan['alamat_lokasi']) ?></span></div>
                    <div class="flex justify-between py-1 border-b border-slate-100">
                        <span class="text-slate-400">Tanggal Masuk:</span>
                        <span class="font-bold text-slate-800">
                            <?= htmlspecialchars((new IntlDateFormatter('id_ID', IntlDateFormatter::LONG, IntlDateFormatter::NONE, 'Asia/Jakarta', IntlDateFormatter::GREGORIAN, 'dd MMMM yyyy'))->format(strtotime($pesanan['tanggal_masuk']))) ?>
                        </span>
                    </div>

                    <div class="flex justify-between py-1 border-b border-slate-100">
                        <span class="text-slate-400">Estimasi Selesai:</span>
                        <span class="font-bold text-slate-800">
                            <?= htmlspecialchars((new IntlDateFormatter('id_ID', IntlDateFormatter::LONG, IntlDateFormatter::NONE, 'Asia/Jakarta', IntlDateFormatter::GREGORIAN, 'dd MMMM yyyy'))->format(strtotime($pesanan['estimasi_selesai']))) ?>
                        </span>
                    </div>

                    <div class="flex justify-between py-1 border-b border-slate-100">
                        <span class="text-slate-400">Tanggal Selesai:</span>
                        <span id="detail-tanggal-selesai" class="font-bold text-slate-500">
                            <?= !empty($pesanan['tanggal_selesai'])
                                ? htmlspecialchars((new IntlDateFormatter('id_ID', IntlDateFormatter::LONG, IntlDateFormatter::NONE, 'Asia/Jakarta', IntlDateFormatter::GREGORIAN, 'dd MMMM yyyy'))->format(strtotime($pesanan['tanggal_selesai'])))
                                : 'Belum Selesai' ?>
                        </span>
                    </div>
                    <div class="flex justify-between py-1 items-center">
                        <span class="text-slate-400">Status Bayar:</span>
                        <?php if ($pesanan['status_bayar'] === 'Lunas'): ?>
                            <span class="font-extrabold text-emerald-600 bg-emerald-100 px-2.5 py-1 rounded-md text-[10px]"><?= htmlspecialchars($pesanan['status_bayar']) ?> - <?= htmlspecialchars($pesanan['metode_bayar']) ?></span>
                        <?php else: ?>
                            <span class="font-extrabold text-slate-600 bg-slate-100 px-2.5 py-1 rounded-md text-[10px]"><?= htmlspecialchars($pesanan['status_bayar']) ?> - <?= htmlspecialchars($pesanan['metode_bayar']) ?></span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Status Pengerjaan Card -->
                <div class="bg-brand-darkCard text-white p-6 rounded-3xl shadow-xl flex flex-col justify-center">
                    <h3 class="text-xs sm:text-sm font-bold text-slate-300 text-center mb-4">Status Pengerjaan</h3>
                    <div class="w-full">
                        <label class="block text-[10px] font-extrabold text-slate-400 uppercase tracking-wider mb-2 text-left">STATUS SAAT INI</label>
                        <div class="relative w-full">
                            <?php $statusUrutan = ['Menunggu', 'Diproses', 'Selesai', 'Diambil']; $statusAktifIndex = array_search($pesanan['status'], $statusUrutan, true); ?>
                            <select id="detail-status-select" data-order-id="<?= (int) $pesanan['id_pesanan'] ?>" class=" w-full appearance-none bg-slate-800/80 border border-slate-700/80 text-white font-bold text-xs sm:text-sm rounded-xl px-4 py-3 pr-10 outline-none focus:border-brand-yellow text-left transition cursor-pointer">
                                <?php foreach ($statusUrutan as $index => $statusOption): ?>
                                    <option class="bg-slate-900 text-white" value="<?= $statusOption ?>" <?= $pesanan['status'] === $statusOption ? 'selected' : '' ?> <?= abs($index - $statusAktifIndex) > 1 ? 'disabled' : '' ?>><?= $statusOption === 'Diproses' ? 'Sedang Diproses' : ($statusOption === 'Selesai' ? 'Selesai Diproses' : $statusOption) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400">
                                <i class="fas fa-chevron-down text-xs"></i>
                            </div>

                            <p id="status-save-message" class="mt-2 text-xs"></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Daftar Barang -->
            <div class="bg-white p-4 sm:p-6 md:p-8 rounded-3xl border border-slate-200 shadow-sm space-y-4">
                <h4 class="text-xs font-extrabold text-slate-800 uppercase tracking-wider">
                    Daftar Barang (<?= count($detailBarang) ?>)
                </h4>

                <div class="space-y-3">
                    <?php foreach ($detailBarang as $item): ?>
                        <div class="p-3 sm:p-4 border border-slate-200 rounded-2xl flex items-center gap-3 sm:gap-4 bg-white hover:border-slate-300 transition">

                            <div data-item-before-thumb="<?= (int) $item['id_detail_pesanan'] ?>" class="w-14 h-14 sm:w-16 sm:h-16 shrink-0 bg-slate-100 rounded-xl flex items-center justify-center text-slate-400 border border-slate-200 overflow-hidden">
                                <?php if (!empty($item['foto_before'])): ?>
                                    <img src="/<?= htmlspecialchars($item['foto_before']) ?>" alt="Foto barang" loading="lazy" decoding="async" class="w-full h-full object-cover">
                                <?php else: ?>
                                    <i class="fas fa-tshirt text-lg"></i>
                                <?php endif; ?>
                            </div>

                            <div class="flex-1 min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h5 class="font-extrabold text-slate-900 text-sm">
                                        <?= htmlspecialchars($item['nama_barang']) ?>
                                    </h5>

                                    <?php if (!empty($item['warna'])): ?>
                                        <span class="text-[10px] font-semibold text-slate-500 bg-slate-100 px-2 py-0.5 rounded">
                                            <?= htmlspecialchars($item['warna']) ?>
                                        </span>
                                    <?php endif; ?>
                                </div>

                                <div class="text-xs text-slate-500 space-y-0.5 mt-1 font-medium">
                                    <p class="leading-relaxed break-words">
                                        <?= htmlspecialchars($item['nama_layanan']) ?> (<?= htmlspecialchars(number_format(($item['harga_satuan'] ?? 0), 0, ',', '.')); ?>)
                                    </p>

                                    <?php foreach ($item['treatments'] as $treat): ?>
                                        <?php $treatmentCepat = in_array(mb_strtolower(trim((string) ($treat['nama_treatment'] ?? ''))), ['express', 'prioritas'], true); ?>
                                        <p class="leading-relaxed break-words <?= $treatmentCepat ? 'font-extrabold text-slate-800' : '' ?>">
                                            <?= htmlspecialchars($treat['nama_treatment']) ?> (<?= htmlspecialchars(number_format(($treat['harga'] ?? 0), 0, ',', '.')); ?>)
                                        </p>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <div class="shrink-0 self-center text-right">
                                <span class="font-black text-slate-900 text-sm whitespace-nowrap">
                                    <?= htmlspecialchars(number_format(($item['subtotal'] ?? 0), 0, ',', '.')) ?>
                                </span>
                            </div>

                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="bg-white rounded-3xl border border-slate-200 p-8 shadow-sm space-y-4">
                <h3 class="text-xs font-extrabold text-slate-800 uppercase tracking-wider">Dokumentasi Foto Sebelum & Sesudah</h3>
                <p class="text-xs font-bold text-slate-700 mb-2">Foto Before / Sebelum Dicuci</p>
                <div class="grid <?= count($detailBarang) === 1 ? 'grid-cols-1' : 'grid-cols-2' ?> gap-6">
                    <?php foreach ($detailBarang as $item): ?>
                        <div class="detail-photo-item" data-photo-type="before" data-detail-id="<?= (int) $item['id_detail_pesanan'] ?>" data-order-id="<?= (int) $pesanan['id_pesanan'] ?>">
                            <p class="text-xs font-extrabold text-slate-800 mb-1">
                                <?= htmlspecialchars($item['nama_barang']) ?>
                            </p>

                            <div data-photo-box class="w-full h-44 bg-slate-200 rounded-2xl overflow-hidden border border-slate-200">
                                <?php if (!empty($item['foto_before'])): ?>
                                    <img src="/<?= htmlspecialchars($item['foto_before']) ?>" data-photo-zoom="/<?= htmlspecialchars($item['foto_before'], ENT_QUOTES, 'UTF-8') ?>" alt="Foto Before" loading="lazy" decoding="async" class="w-full h-full object-cover cursor-zoom-in">
                                <?php else: ?>
                                    <div class="w-full h-full flex items-center justify-center text-xs text-slate-400">
                                        Foto belum tersedia
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="flex gap-2 mt-2">
                                <button type="button" data-detail-photo-action="gallery" class="flex-1 px-3 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[10px] font-bold">Pilih Foto</button>
                                <button type="button" data-detail-photo-action="camera" class="flex-1 px-3 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[10px] font-bold">Kamera</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <p class="text-xs font-bold text-slate-700 mb-2">Foto After / Sesudah Dicuci</p>
                <div class="grid <?= count($detailBarang) === 1 ? 'grid-cols-1' : 'grid-cols-2' ?> gap-6 mt-6">
                    <?php foreach ($detailBarang as $item): ?>
                        <div class="detail-photo-item" data-photo-type="after" data-detail-id="<?= (int) $item['id_detail_pesanan'] ?>" data-order-id="<?= (int) $pesanan['id_pesanan'] ?>">
                            <p class="text-xs font-extrabold text-slate-800 mb-1">
                                <?= htmlspecialchars($item['nama_barang']) ?>
                            </p>

                            <div data-photo-box class="w-full h-44 bg-slate-200 rounded-2xl overflow-hidden border border-slate-200">
                                <?php if (!empty($item['foto_sesudah'])): ?>
                                    <img src="/<?= htmlspecialchars($item['foto_sesudah']) ?>" data-photo-zoom="/<?= htmlspecialchars($item['foto_sesudah'], ENT_QUOTES, 'UTF-8') ?>" alt="Foto After" loading="lazy" decoding="async" class="w-full h-full object-cover cursor-zoom-in">
                                <?php else: ?>
                                    <div class="upload-box-trigger w-full h-44 border-2 border-dashed border-slate-300 rounded-2xl flex flex-col items-center justify-center text-center p-4 hover:bg-slate-50 cursor-pointer">
                                        <p class="text-[10px] text-slate-400 mt-1">
                                            Belum diunggah
                                        </p>
                                    </div>

                                <?php endif; ?>
                            </div>
                            <div class="flex gap-2 mt-2">
                                <button type="button" data-detail-photo-action="gallery" class="flex-1 px-3 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[10px] font-bold">Pilih Foto</button>
                                <button type="button" data-detail-photo-action="camera" class="flex-1 px-3 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[10px] font-bold">Kamera</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="mt-4 p-4 bg-yellow-50 border border-yellow-200 rounded-2xl flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-brand-yellow/20 text-yellow-800 flex items-center justify-center text-sm font-bold">
                        <i class="fab fa-whatsapp"></i>
                    </div>

                    <div>
                        <h5 class="text-xs font-extrabold text-slate-900">Kirim Dokumentasi via WhatsApp</h5>
                        <p id="detail-whatsapp-customer" class="text-[10px] text-slate-500 font-medium"><?= htmlspecialchars($pesanan['nama_customer']) . ' • ' . htmlspecialchars($pesanan['no_hp']) ?></p>
                        <p class="text-[10px] text-yellow-800 font-medium mt-0.5">Foto After wajib tersedia sebelum dokumentasi penyelesaian dikirim.</p>
                    </div>
                </div>

                <button id="btn-kirim-dokumentasi" type="button" <?= $detailSemuaFotoAfter ? '' : 'disabled' ?> class="px-4 py-2 rounded-xl text-xs font-bold flex items-center gap-2 <?= $detailSemuaFotoAfter ? 'bg-brand-yellow text-slate-900 cursor-pointer' : 'bg-slate-200 text-slate-400 cursor-not-allowed' ?>" onclick="kirimDokumentasi()">
                    <i class="fas fa-paper-plane"></i> Kirim Foto After
                </button>
            </div>


            <!-- Footer Summary & Cetak Invoice -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div class="w-full sm:w-auto flex justify-between sm:block">
                    <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">Total Tagihan Keseluruhan</p>
                    <h3 class="text-2xl md:text-3xl font-black text-slate-900">Rp <?= htmlspecialchars(number_format(($pesanan['total_bayar'] ?? 0), 0, ',', '.')) ?></h3>
                </div>
                <div class="flex items-center gap-3 w-full sm:w-auto">
                    <a href="/invoice?id= <?= htmlspecialchars($pesanan['id_pesanan']) ?>" class="w-full sm:w-auto text-center px-6 py-3.5 bg-brand-darkCard hover:bg-slate-800 text-white rounded-xl text-xs font-extrabold transition shadow-lg flex items-center justify-center gap-2">
                        <i class="fas fa-print"></i> Cetak Invoice
                    </a>
                </div>
            </div>
        </div>
    </main>
</div>
<div id="csrf-data" data-token="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>"></div>
<script>
    const statusSelect = document.getElementById('detail-status-select');
    const statusMessage = document.getElementById('status-save-message');

    if (statusSelect) {
        let statusSebelumnya = statusSelect.value;

        statusSelect.addEventListener('change', async function() {
            const statusBaru = this.value;
            const idPesanan = this.dataset.orderId;

            statusSelect.disabled = true;
            statusMessage.className = 'mt-2 text-xs text-yellow-400';

            try {
                const response = await fetch('/pesanan/updateStatus', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        id_pesanan: idPesanan,
                        status: statusBaru,
                        csrf_token: document.getElementById('csrf-data')?.dataset.token
                    })
                });

                const result = await response.json();

                if (!response.ok || !result.success) {
                    throw new Error(result.message || 'Status gagal disimpan.');
                }

                statusSebelumnya = statusBaru;
                if (Object.prototype.hasOwnProperty.call(result, 'tanggal_selesai')) {
                    const elemenTanggalSelesai = document.getElementById('detail-tanggal-selesai');
                    if (elemenTanggalSelesai) {
                        if (result.tanggal_selesai) {
                            const tanggalSelesai = new Date(`${result.tanggal_selesai}T00:00:00+07:00`);
                            elemenTanggalSelesai.textContent = new Intl.DateTimeFormat('id-ID', {
                                day: 'numeric', month: 'long', year: 'numeric', timeZone: 'Asia/Jakarta'
                            }).format(tanggalSelesai);
                        } else {
                            elemenTanggalSelesai.textContent = 'Belum Selesai';
                        }
                    }
                }
                const urutanStatus = ['Menunggu', 'Diproses', 'Selesai', 'Diambil'];
                const indeksStatus = urutanStatus.indexOf(statusBaru);
                Array.from(statusSelect.options).forEach((option) => {
                    const indeksOption = urutanStatus.indexOf(option.value);
                    option.disabled = Math.abs(indeksOption - indeksStatus) > 1;
                });
                statusMessage.textContent = 'Status berhasil diperbarui.';
                statusMessage.className = 'mt-2 text-xs text-green-400';
                Swal.fire({
                    icon: 'success',
                    title: 'Status diperbarui',
                    text: result.message || 'Status pesanan berhasil diperbarui.'
                });
            } catch (error) {
                statusSelect.value = statusSebelumnya;
                const pesanAman = error.name === 'TypeError'
                    ? 'Koneksi bermasalah. Periksa jaringan lalu coba lagi.'
                    : (error.name === 'SyntaxError' || error.message === 'Gagal memperbarui status pesanan.'
                        ? 'Status gagal diperbarui. Silakan coba lagi.'
                        : (error.message || 'Status gagal diperbarui. Silakan coba lagi.'));
                statusMessage.textContent = pesanAman;
                statusMessage.className = 'mt-2 text-xs text-red-400';
                Swal.fire({
                    icon: 'error',
                    title: 'Status belum berubah',
                    text: pesanAman,
                    confirmButtonColor: '#dc2626'
                });
            } finally {
                statusSelect.disabled = false;
            }
        });
    }

    const formHapusPesanan = document.getElementById('form-hapus-pesanan');
    formHapusPesanan?.addEventListener('submit', function(e) {
        e.preventDefault();

        const form = this;

        Swal.fire({
            title: 'Hapus Pesanan?',
            text: 'Data pesanan yang dihapus tidak dapat dikembalikan!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
</script>

<script>
    const BASE_URL = 'https://kickdropshoe.web.id';

    const dataDokumentasi = {
        kodePesanan: <?= json_encode($pesanan['kode_pesanan']) ?>,
        namaCustomer: <?= json_encode($pesanan['nama_customer']) ?>,
        noHp: <?= json_encode($pesanan['no_hp']) ?>,
        barang: <?= json_encode(array_map(function ($item) {
                    return [
                        'id_detail_pesanan' => (int) $item['id_detail_pesanan'],
                        'nama_barang' => $item['nama_barang'],
                        'foto_sesudah' => $item['foto_sesudah'] ?? ''
                    ];
                }, $detailBarang), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>
    };

    function sinkronkanTombolDokumentasi() {
        const tombol = document.getElementById('btn-kirim-dokumentasi');
        if (!tombol) return;

        const siap = dataDokumentasi.barang.length > 0 &&
            dataDokumentasi.barang.every(item => item.foto_sesudah);
        tombol.disabled = !siap;
        tombol.classList.toggle('bg-brand-yellow', siap);
        tombol.classList.toggle('text-slate-900', siap);
        tombol.classList.toggle('cursor-pointer', siap);
        tombol.classList.toggle('bg-slate-200', !siap);
        tombol.classList.toggle('text-slate-400', !siap);
        tombol.classList.toggle('cursor-not-allowed', !siap);
    }

    document.addEventListener('click', function(event) {
        const button = event.target.closest('[data-detail-photo-action]');
        if (!button) return;

        const card = button.closest('.detail-photo-item');
        const photoBox = card?.querySelector('[data-photo-box]');
        if (!card || !photoBox) return;

        const input = document.createElement('input');
        input.type = 'file';
        input.accept = 'image/jpeg,image/png,image/webp';
        input.hidden = true;
        document.body.appendChild(input);
        input.addEventListener('cancel', () => input.remove(), { once: true });
        input.addEventListener('change', async function() {
            const file = input.files?.[0];
            if (!file) {
                input.remove();
                return;
            }
            if (file.size > 5 * 1024 * 1024) {
                input.remove();
                Swal.fire({ icon: 'warning', title: 'Foto terlalu besar', text: 'Ukuran foto maksimal 5 MB.' });
                return;
            }
            if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
                input.remove();
                Swal.fire({ icon: 'warning', title: 'Format foto tidak didukung', text: 'Pilih foto berformat JPG, PNG, atau WEBP.' });
                return;
            }

            const fotoUpload = await compressPhotoForUpload(file);
            const formData = new FormData();
            formData.append('csrf_token', document.getElementById('csrf-data')?.dataset.token || '');
            formData.append('id_pesanan', card.dataset.orderId);
            formData.append('id_detail_pesanan', card.dataset.detailId);
            formData.append('jenis', card.dataset.photoType);
            formData.append('foto', fotoUpload, fotoUpload.name);

            Swal.fire({ title: 'Mengunggah foto…', allowOutsideClick: false, allowEscapeKey: false, didOpen: () => Swal.showLoading() });
            try {
                const response = await fetch('/pesanan/updateFoto', {
                    method: 'POST',
                    body: formData,
                    credentials: 'same-origin',
                    headers: { 'Accept': 'application/json' }
                });
                const result = await response.json();
                if (!response.ok || !result.success) throw new Error(result.message || 'Foto gagal diperbarui.');

                const image = document.createElement('img');
                image.src = '/' + String(result.path).replace(/^\/+/, '') + '?v=' + Date.now();
                image.alt = card.dataset.photoType === 'before' ? 'Foto Before' : 'Foto After';
                image.dataset.photoZoom = image.src;
                image.className = 'w-full h-full object-cover cursor-zoom-in';
                image.loading = 'lazy';
                image.decoding = 'async';
                photoBox.replaceChildren(image);

                if (card.dataset.photoType === 'before') {
                    const thumbnail = document.querySelector(`[data-item-before-thumb="${card.dataset.detailId}"]`);
                    if (thumbnail) {
                        const thumbnailImage = image.cloneNode();
                        thumbnailImage.removeAttribute('data-photo-zoom');
                        thumbnailImage.className = 'w-full h-full object-cover';
                        thumbnail.replaceChildren(thumbnailImage);
                    }
                } else {
                    const item = dataDokumentasi.barang.find(row => String(row.id_detail_pesanan) === String(card.dataset.detailId));
                    if (item) item.foto_sesudah = result.path;
                    sinkronkanTombolDokumentasi();
                }

                Swal.fire({ icon: 'success', title: 'Foto diperbarui', text: result.message });
            } catch (error) {
                const message = error.name === 'TypeError'
                    ? 'Koneksi bermasalah. Periksa jaringan lalu coba lagi.'
                    : error.message;
                Swal.fire({ icon: 'error', title: 'Foto belum diperbarui', text: message || 'Silakan coba lagi.' });
            } finally {
                input.remove();
            }
        }, { once: true });

        if (button.dataset.detailPhotoAction === 'camera') {
            ambilFotoDariKamera(input, document.body, photoBox);
        } else {
            input.click();
        }
    });

    function buatUrlFoto(foto) {
        if (!foto) return '';

        const namaFile = String(foto).split('/').pop();

        return BASE_URL + '/dokumentasi/' + encodeURIComponent(namaFile);
    }

    function kirimDokumentasi() {
        let nomor = String(dataDokumentasi.noHp || '').replace(/\D/g, '');

        if (nomor.startsWith('0')) {
            nomor = '62' + nomor.substring(1);
        } else if (nomor.startsWith('8')) {
            nomor = '62' + nomor;
        }

        if (nomor.length < 10) {
            Swal.fire({
                icon: 'error',
                title: 'Nomor Tidak Valid',
                text: 'Nomor WhatsApp pelanggan tidak valid.'
            });

            return;
        }

        const barang = dataDokumentasi.barang;

        if (!barang.length || barang.some(item => !item.foto_sesudah)) {
            Swal.fire({
                icon: 'warning',
                title: 'Foto Belum Lengkap',
                text: 'Pastikan semua foto after sudah diunggah sebelum mengirim dokumentasi.'
            });

            return;
        }

        const daftarFoto = barang.map((item, index) => {
            const urlFoto = buatUrlFoto(item.foto_sesudah);

            return `${index + 1}. ${item.nama_barang || 'Barang'}\n${urlFoto}`;
        }).join('\n\n');

        const pesan = [
            `Halo Kak ${dataDokumentasi.namaCustomer || 'Customer'},`,
            '',
            'Terima kasih telah mempercayakan perawatan barang Anda kepada *KickDropShoe*.',
            '',
            'Kami informasikan bahwa pesanan Anda telah selesai dikerjakan.',
            '',
            '*DETAIL PESANAN*',
            `Kode Pesanan: #${dataDokumentasi.kodePesanan}`,
            `Jumlah Barang: ${barang.length} item`,
            '',
            '*DOKUMENTASI FOTO AFTER*',
            '',
            daftarFoto,
            '',
            'Silakan tekan tautan di atas untuk melihat foto hasil pengerjaan.',
            '',
            'Terima kasih telah menggunakan layanan *KickDropShoe*!',
            '',
            'Salam bersih,',
            '*Tim KickDropShoe*'
        ].join('\n');

        const urlWhatsApp = `https://wa.me/${nomor}?text=${encodeURIComponent(pesan)}`;

        const whatsapp = window.open(urlWhatsApp, '_blank', 'noopener,noreferrer');
        if (!whatsapp) {
            Swal.fire({
                icon: 'warning',
                title: 'WhatsApp belum terbuka',
                text: 'Izinkan pop-up pada browser, lalu coba kembali.'
            });
            return;
        }

        Swal.fire({
            icon: 'success',
            title: 'Pesan dokumentasi siap',
            text: 'WhatsApp sudah dibuka. Periksa pesan dan foto sebelum mengirimnya.',
            confirmButtonColor: '#16a34a'
        });
    }

    sinkronkanTombolDokumentasi();
</script>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

<?php

class DetailPesanan
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getBarangByPesananId(int $idPesanan): array
    {
        $stmt = $this->db->prepare("
            SELECT
                dp.id_detail_pesanan,
                dp.nama_barang,
                dp.merk,
                dp.warna,
                dp.jumlah,
                dp.harga_satuan,
                dp.subtotal,
                dp.status_pengerjaan,
                dp.foto_before,
                dp.foto_sesudah,
                dp.catatan,
                COALESCE(l.nama_layanan, pk.nama_paket) AS nama_layanan,
                COALESCE(l.kategori, 'Package') AS kategori,
                dp.id_layanan,
                dp.id_paket,
                dtt.id_treatment_tambahan,
                tt.nama_treatment AS treatment_nama,
                dtt.harga AS treatment_harga
            FROM detail_pesanan dp
            LEFT JOIN layanan l ON l.id_layanan = dp.id_layanan
            LEFT JOIN paket pk ON pk.id_paket = dp.id_paket
            LEFT JOIN detail_treatment_tambahan dtt
                ON dtt.id_detail_pesanan = dp.id_detail_pesanan
            LEFT JOIN treatment_tambahan tt
                ON tt.id_treatment_tambahan = dtt.id_treatment_tambahan
            WHERE dp.id_pesanan = :id
            ORDER BY dp.id_detail_pesanan, dtt.id_treatment_tambahan
        ");
        $stmt->execute(['id' => $idPesanan]);

        $barangById = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $detailId = (int) $row['id_detail_pesanan'];
            if (!isset($barangById[$detailId])) {
                $barangById[$detailId] = [
                    'id_detail_pesanan' => $row['id_detail_pesanan'],
                    'nama_barang' => $row['nama_barang'],
                    'merk' => $row['merk'],
                    'warna' => $row['warna'],
                    'jumlah' => $row['jumlah'],
                    'harga_satuan' => $row['harga_satuan'],
                    'subtotal' => $row['subtotal'],
                    'status_pengerjaan' => $row['status_pengerjaan'],
                    'foto_before' => $row['foto_before'],
                    'foto_sesudah' => $row['foto_sesudah'],
                    'catatan' => $row['catatan'],
                    'nama_layanan' => $row['nama_layanan'],
                    'kategori' => $row['kategori'],
                    'id_layanan' => $row['id_layanan'],
                    'id_paket' => $row['id_paket'],
                    'treatments' => [],
                ];
            }

            if ($row['id_treatment_tambahan'] !== null) {
                $barangById[$detailId]['treatments'][] = [
                    'id_detail_pesanan' => $row['id_detail_pesanan'],
                    'id_treatment_tambahan' => $row['id_treatment_tambahan'],
                    'nama_treatment' => $row['treatment_nama'],
                    'harga' => $row['treatment_harga'],
                ];
            }
        }

        return array_values($barangById);
    }
}

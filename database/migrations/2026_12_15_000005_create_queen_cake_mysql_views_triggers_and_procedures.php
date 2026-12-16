<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::connection()->getDriverName() !== 'mysql') {
            return;
        }

        // 1. View: Ringkasan Pesanan (menghitung total tagihan & total bayar tanpa melanggar 3NF)
        DB::unprepared('DROP VIEW IF EXISTS v_ringkasan_pesanan');
        DB::unprepared("
            CREATE VIEW v_ringkasan_pesanan AS
            SELECT
                p.id_pesanan,
                p.kode_pesanan,
                p.jenis_pesanan,
                p.tgl_pesan,
                p.tgl_ambil,
                p.status_pesanan,
                pl.id_pelanggan,
                pl.nama_pelanggan,
                pl.no_whatsapp,
                COALESCE(d.total_item, 0) AS total_item,
                COALESCE(d.total_tagihan, 0) AS total_tagihan,
                COALESCE(b.total_terbayar, 0) AS total_terbayar,
                GREATEST(COALESCE(d.total_tagihan, 0) - COALESCE(b.total_terbayar, 0), 0) AS sisa_tagihan,
                CASE
                    WHEN COALESCE(d.total_tagihan, 0) > 0 AND COALESCE(b.total_terbayar, 0) >= COALESCE(d.total_tagihan, 0) THEN 'Lunas'
                    WHEN COALESCE(b.total_terbayar, 0) > 0 THEN 'DP / Sebagian'
                    ELSE 'Belum Bayar'
                END AS status_pembayaran_ringkas
            FROM pesanan p
            INNER JOIN pelanggan pl ON pl.id_pelanggan = p.id_pelanggan
            LEFT JOIN (
                SELECT
                    id_pesanan,
                    SUM(jumlah) AS total_item,
                    SUM(jumlah * harga_saat_pesan) AS total_tagihan
                FROM detail_pesanan
                GROUP BY id_pesanan
            ) d ON d.id_pesanan = p.id_pesanan
            LEFT JOIN (
                SELECT
                    id_pesanan,
                    SUM(jumlah_bayar) AS total_terbayar
                FROM pembayaran
                GROUP BY id_pesanan
            ) b ON b.id_pesanan = p.id_pesanan
        ");

        // 2. View: Stok Ready Aktif & Peringatan Masa Simpan (2-3 hari ruang, 7+ hari kulkas)
        DB::unprepared('DROP VIEW IF EXISTS v_stok_ready_aktif');
        DB::unprepared("
            CREATE VIEW v_stok_ready_aktif AS
            SELECT
                ph.id_produksi,
                ph.id_varian,
                k.nama_kategori,
                pk.nama_kue,
                pk.satuan,
                vk.nama_varian,
                vk.harga_jual,
                ph.tgl_produksi,
                ph.jumlah_diproduksi,
                ph.alokasi_po,
                ph.sisa_stok_ready,
                ph.metode_simpan,
                ph.tgl_kedaluwarsa,
                ph.status_batch,
                DATEDIFF(ph.tgl_kedaluwarsa, CURDATE()) AS sisa_hari_simpan,
                CASE
                    WHEN DATEDIFF(ph.tgl_kedaluwarsa, CURDATE()) < 0 THEN 'Melewati Batas (Risiko Jamur)'
                    WHEN DATEDIFF(ph.tgl_kedaluwarsa, CURDATE()) <= 1 THEN 'Segera Kedaluwarsa'
                    ELSE 'Aman'
                END AS status_kesegaran
            FROM produksi_harian ph
            INNER JOIN varian_kue vk ON vk.id_varian = ph.id_varian
            INNER JOIN produk_kue pk ON pk.id_produk = vk.id_produk
            INNER JOIN kategori k ON k.id_kategori = pk.id_kategori
            WHERE ph.status_batch = 'Tersedia' AND ph.sisa_stok_ready > 0
        ");

        // 3. View: Rekap Kebutuhan Produksi PO per Tanggal Ambil
        DB::unprepared('DROP VIEW IF EXISTS v_rekap_kebutuhan_po_harian');
        DB::unprepared("
            CREATE VIEW v_rekap_kebutuhan_po_harian AS
            SELECT
                DATE(p.tgl_ambil) AS tgl_target_ambil,
                vk.id_varian,
                pk.nama_kue,
                vk.nama_varian,
                pk.satuan,
                SUM(dp.jumlah) AS total_qty_po,
                COUNT(DISTINCT p.id_pesanan) AS jumlah_pesanan_po
            FROM detail_pesanan dp
            INNER JOIN pesanan p ON p.id_pesanan = dp.id_pesanan
            INNER JOIN varian_kue vk ON vk.id_varian = dp.id_varian
            INNER JOIN produk_kue pk ON pk.id_produk = vk.id_produk
            WHERE p.jenis_pesanan = 'Pre-Order'
              AND p.status_pesanan IN ('Menunggu', 'Diproses')
            GROUP BY DATE(p.tgl_ambil), vk.id_varian, pk.nama_kue, vk.nama_varian, pk.satuan
        ");

        // 4. Trigger: Catat otomatis log_stok setiap batch produksi baru ditambahkan
        DB::unprepared('DROP TRIGGER IF EXISTS trg_produksi_harian_after_insert');
        DB::unprepared("
            CREATE TRIGGER trg_produksi_harian_after_insert
            AFTER INSERT ON produksi_harian
            FOR EACH ROW
            BEGIN
                INSERT INTO log_stok (
                    id_produksi, tgl_log, jenis_mutasi, jumlah_perubahan,
                    stok_ready_sebelum, stok_ready_sesudah, keterangan, created_at, updated_at
                ) VALUES (
                    NEW.id_produksi,
                    NOW(),
                    'Masuk Produksi',
                    NEW.jumlah_diproduksi,
                    0,
                    NEW.sisa_stok_ready,
                    CONCAT('Produksi harian batch ', DATE_FORMAT(NEW.tgl_produksi, '%Y-%m-%d'), ' (PO: ', NEW.alokasi_po, ', Ready: ', NEW.sisa_stok_ready, ')'),
                    NOW(),
                    NOW()
                );
            END
        ");

        // 5. Trigger: Otomatis sinkronkan status_batch ('Habis' / 'Tersedia') saat stok berubah
        DB::unprepared('DROP TRIGGER IF EXISTS trg_produksi_harian_before_update');
        DB::unprepared("
            CREATE TRIGGER trg_produksi_harian_before_update
            BEFORE UPDATE ON produksi_harian
            FOR EACH ROW
            BEGIN
                IF NEW.status_batch <> 'Kedaluwarsa' THEN
                    IF NEW.sisa_stok_ready = 0 AND NEW.alokasi_po = 0 THEN
                        SET NEW.status_batch = 'Habis';
                    ELSEIF NEW.sisa_stok_ready > 0 AND OLD.status_batch = 'Habis' AND NEW.status_batch = 'Habis' THEN
                        SET NEW.status_batch = 'Tersedia';
                    END IF;
                END IF;
            END
        ");

        // 6. Trigger: Otomatis tandai pesanan Selesai ketika pelunasan lunas dicatat
        DB::unprepared('DROP TRIGGER IF EXISTS trg_pembayaran_after_insert');
        DB::unprepared("
            CREATE TRIGGER trg_pembayaran_after_insert
            AFTER INSERT ON pembayaran
            FOR EACH ROW
            BEGIN
                IF NEW.status_bayar = 'Lunas' AND NEW.tahap_bayar IN ('Pelunasan', 'Lunas Langsung') THEN
                    UPDATE pesanan
                    SET status_pesanan = 'Selesai', updated_at = NOW()
                    WHERE id_pesanan = NEW.id_pesanan
                      AND status_pesanan <> 'Dibatalkan';
                END IF;
            END
        ");

        // 7. Stored Procedure: Tandai seluruh batch melewati batas simpan menjadi Kedaluwarsa & catat log
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_tandai_batch_kedaluwarsa');
        DB::unprepared("
            CREATE PROCEDURE sp_tandai_batch_kedaluwarsa(IN p_tanggal DATE)
            BEGIN
                INSERT INTO log_stok (
                    id_produksi, tgl_log, jenis_mutasi, jumlah_perubahan,
                    stok_ready_sebelum, stok_ready_sesudah, keterangan, created_at, updated_at
                )
                SELECT
                    id_produksi,
                    NOW(),
                    'Kedaluwarsa',
                    -CAST(sisa_stok_ready AS SIGNED),
                    sisa_stok_ready,
                    0,
                    CONCAT('Batch melewati batas simpan (', DATE_FORMAT(tgl_kedaluwarsa, '%Y-%m-%d'), ')'),
                    NOW(),
                    NOW()
                FROM produksi_harian
                WHERE status_batch = 'Tersedia'
                  AND tgl_kedaluwarsa < p_tanggal
                  AND sisa_stok_ready > 0;

                UPDATE produksi_harian
                SET status_batch = 'Kedaluwarsa',
                    sisa_stok_ready = 0,
                    updated_at = NOW()
                WHERE status_batch = 'Tersedia'
                  AND tgl_kedaluwarsa < p_tanggal;
            END
        ");
    }

    public function down(): void
    {
        if (DB::connection()->getDriverName() !== 'mysql') {
            return;
        }

        DB::unprepared('DROP PROCEDURE IF EXISTS sp_tandai_batch_kedaluwarsa');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_pembayaran_after_insert');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_produksi_harian_before_update');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_produksi_harian_after_insert');
        DB::unprepared('DROP VIEW IF EXISTS v_rekap_kebutuhan_po_harian');
        DB::unprepared('DROP VIEW IF EXISTS v_stok_ready_aktif');
        DB::unprepared('DROP VIEW IF EXISTS v_ringkasan_pesanan');
    }
};

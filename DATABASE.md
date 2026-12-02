# DATABASE.md — Skema PostgreSQL LabPinjam (PSAS Basis Data)

Database menggunakan PostgreSQL (`DB_CONNECTION=pgsql`, `db_peminjaman_alat`).

## Tabel & Relasi
1. `users` (`id_user` PK, `username` UNIQUE, `password`, `role` CHECK IN `admin`/`petugas`/`peminjam`) — 10 akun.
2. `kategori` (`id_kategori` PK, `nama_kategori` UNIQUE) — 5 kategori lab.
3. `alat` (`id_alat` PK, `id_kategori` FK, `nama_alat`, `jumlah_tersedia >= 0`, `stok_total >= 0`, `kondisi`) — 25 alat.
4. `peminjaman` (`id_peminjaman` PK, `id_user` FK, `id_petugas` FK, `tanggal_pinjam`, `status` CHECK IN `menunggu`/`disetujui`/`ditolak`/`selesai`) — 20 transaksi.
5. `detail_peminjaman` (`id_detail` PK, `id_peminjaman` FK, `id_alat` FK, `jumlah_pinjam > 0`).
6. `pengembalian` (`id_pengembalian` PK, `id_peminjaman` UNIQUE FK, `id_petugas` FK, `tanggal_kembali`, `denda >= 0`).
7. `log_aktivitas` (`id_log` PK, `id_user` FK, `aksi`, `waktu`).

Lihat [docs/ERD.md](docs/ERD.md) dan skrip SQL di `database/sql/`.

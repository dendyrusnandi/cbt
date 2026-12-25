-- ============================================================
-- CBT10 Performance Optimization Indexes (300+ Concurrent Users)
-- Aman dijalankan di MySQL 5.7+ / MariaDB 10.1+ (cPanel/Shared Hosting)
-- ============================================================

-- 1. Tabel Ujian (pencarian utama berdasarkan kode, kelas, guru)
CREATE INDEX idx_ujian_kode ON ujian (kode(64));
CREATE INDEX idx_ujian_kelas ON ujian (kelas_id);
CREATE INDEX idx_ujian_guru ON ujian (guru_id);

-- 2. Detail Soal (PG/Campuran & Essay)
CREATE INDEX idx_detail_essay_kode ON detail_essay (kode(64));

-- 3. Jawaban Siswa (cegah duplikat + percepat lookup & agregasi monitor)
CREATE INDEX idx_pg_siswa_detail ON pg_siswa (detail_ujian_id);
CREATE INDEX idx_essay_siswa_detail ON essay_siswa (detail_ujian_id);

-- 4. Siswa, Guru, Relasi Kelas/Mapel
CREATE INDEX idx_siswa_kelas ON siswa (kelas_id);
CREATE INDEX idx_gurukelas_guru ON gurukelas (guru_id);
CREATE INDEX idx_gurukelas_kelas ON gurukelas (kelas_id);
CREATE INDEX idx_gurumapel_guru ON gurumapel (guru_id);

-- 5. Notifikasi, Materi, Tugas (dipanggil di setiap halaman siswa)
CREATE INDEX idx_tugas_siswa_siswa_send ON tugas_siswa (siswa_id, date_send(32));
CREATE INDEX idx_tugas_siswa_kode ON tugas_siswa (kode(64));
CREATE INDEX idx_materi_kode ON materi (kode(64));
CREATE INDEX idx_materi_kelas ON materi (kelas_id);
CREATE INDEX idx_tugas_kode ON tugas (kode(64));
CREATE INDEX idx_tugas_kelas ON tugas (kelas_id);

-- 6. Bank Soal
CREATE INDEX idx_bank_soal_kode ON bank_soal (kode(64));
CREATE INDEX idx_bank_soal_guru ON bank_soal (guru_id);
CREATE INDEX idx_detail_bank_pg_kode ON detail_bank_pg (kode(64));
CREATE INDEX idx_detail_bank_essay_kode ON detail_bank_essay (kode(64));

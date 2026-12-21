-- ============================================================
-- Database  : attanwir_db  (Kopsyah Talun Institut Attanwir)
-- Import via phpMyAdmin. SELURUH DATA DI BAWAH ADALAH DATA DUMMY.
-- Akun demo (password: "password") -> WAJIB diganti sebelum produksi.
--   admin   / password
--   petugas / password
-- ============================================================

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS audit_logs, angsuran, pembiayaan, simpanan, anggota, users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
  id_user       INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama_lengkap  VARCHAR(100) NOT NULL,
  username      VARCHAR(50)  NOT NULL,
  password      VARCHAR(255) NOT NULL,
  role          ENUM('admin','petugas') NOT NULL DEFAULT 'petugas',
  status        ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  last_login    DATETIME NULL,
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id_user),
  UNIQUE KEY uk_users_username (username)
) ENGINE=InnoDB;

CREATE TABLE anggota (
  id_anggota        INT UNSIGNED NOT NULL AUTO_INCREMENT,
  kode_anggota      VARCHAR(20)  NOT NULL,            -- ID anggota otomatis, mis. AGT-0001
  nama_anggota      VARCHAR(100) NOT NULL,
  jenis_kelamin     ENUM('L','P') NOT NULL,
  alamat            TEXT NOT NULL,
  no_telepon        VARCHAR(20) NOT NULL,
  tanggal_bergabung DATE NOT NULL,
  status            ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  created_at        TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at        TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id_anggota),
  UNIQUE KEY uk_anggota_kode (kode_anggota),
  KEY idx_anggota_nama (nama_anggota)
) ENGINE=InnoDB;

CREATE TABLE simpanan (
  id_simpanan       INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_anggota        INT UNSIGNED NOT NULL,
  id_user           INT UNSIGNED NULL,                 -- pencatat transaksi
  jenis_simpanan    ENUM('santri','santri_smart','qurban_aqiqah','haji_umroh','idul_fitri','umum_sukarela','anggota') NOT NULL,
  nominal           DECIMAL(15,2) NOT NULL CHECK (nominal > 0),
  tanggal_transaksi DATE NOT NULL,
  keterangan        VARCHAR(255) NULL,
  created_at        TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_simpanan),
  KEY idx_simpanan_tgl (tanggal_transaksi),
  CONSTRAINT fk_simpanan_anggota FOREIGN KEY (id_anggota) REFERENCES anggota(id_anggota) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_simpanan_user    FOREIGN KEY (id_user)    REFERENCES users(id_user)      ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE pembiayaan (
  id_pembiayaan      INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_anggota         INT UNSIGNED NOT NULL,
  id_user            INT UNSIGNED NULL,                -- pencatat pengajuan
  tanggal_pengajuan  DATE NOT NULL,
  jumlah_pembiayaan  DECIMAL(15,2) NOT NULL CHECK (jumlah_pembiayaan > 0),
  tenor              SMALLINT UNSIGNED NOT NULL,       -- dalam bulan
  jenis_akad         VARCHAR(50) NOT NULL,             -- diisi sesuai kebijakan resmi koperasi
  margin_nominal     DECIMAL(15,2) NOT NULL DEFAULT 0, -- total margin/ujrah yang DISEPAKATI (bukan bunga)
  total_kewajiban    DECIMAL(15,2) NOT NULL,           -- jumlah_pembiayaan + margin_nominal
  nominal_angsuran   DECIMAL(15,2) NOT NULL,
  status             ENUM('menunggu','disetujui','ditolak','berjalan','lunas') NOT NULL DEFAULT 'menunggu',
  tanggal_keputusan  DATE NULL,
  id_user_keputusan  INT UNSIGNED NULL,
  catatan            VARCHAR(255) NULL,
  created_at         TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at         TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id_pembiayaan),
  KEY idx_pembiayaan_status (status),
  CONSTRAINT fk_pembiayaan_anggota FOREIGN KEY (id_anggota) REFERENCES anggota(id_anggota) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_pembiayaan_user    FOREIGN KEY (id_user)    REFERENCES users(id_user)      ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT fk_pembiayaan_putus   FOREIGN KEY (id_user_keputusan) REFERENCES users(id_user) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE angsuran (
  id_angsuran     INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_pembiayaan   INT UNSIGNED NOT NULL,
  id_user         INT UNSIGNED NULL,                   -- pencatat pembayaran
  angsuran_ke     SMALLINT UNSIGNED NOT NULL,
  tanggal_bayar   DATE NOT NULL,
  nominal_bayar   DECIMAL(15,2) NOT NULL CHECK (nominal_bayar > 0),
  sisa_kewajiban  DECIMAL(15,2) NOT NULL,
  status          ENUM('belum_lunas','lunas') NOT NULL DEFAULT 'belum_lunas',
  created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_angsuran),
  UNIQUE KEY uk_angsuran_ke (id_pembiayaan, angsuran_ke),
  CONSTRAINT fk_angsuran_pembiayaan FOREIGN KEY (id_pembiayaan) REFERENCES pembiayaan(id_pembiayaan) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_angsuran_user       FOREIGN KEY (id_user)       REFERENCES users(id_user)             ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE audit_logs (
  id_log      BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_user     INT UNSIGNED NULL,
  aksi        VARCHAR(50)  NOT NULL,
  tabel       VARCHAR(50)  NOT NULL,
  id_record   INT UNSIGNED NULL,
  detail      TEXT NULL,
  ip_address  VARCHAR(45) NULL,
  created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_log),
  KEY idx_audit_waktu (created_at),
  CONSTRAINT fk_audit_user FOREIGN KEY (id_user) REFERENCES users(id_user) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

-- ===================== DATA DUMMY =====================
-- hash bcrypt dari kata "password"
INSERT INTO users (nama_lengkap, username, password, role) VALUES
('Administrator Demo', 'admin',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Petugas Demo',       'petugas', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'petugas');

INSERT INTO anggota (kode_anggota, nama_anggota, jenis_kelamin, alamat, no_telepon, tanggal_bergabung, status) VALUES
('AGT-0001','Ahmad Fauzi (dummy)','L','Jl. Mawar No. 1, Contoh Kota','081200000001','2025-01-10','aktif'),
('AGT-0002','Siti Aisyah (dummy)','P','Jl. Melati No. 2, Contoh Kota','081200000002','2025-01-15','aktif'),
('AGT-0003','Muhammad Rizki (dummy)','L','Jl. Kenanga No. 3, Contoh Kota','081200000003','2025-02-01','aktif'),
('AGT-0004','Fatimah Zahra (dummy)','P','Jl. Anggrek No. 4, Contoh Kota','081200000004','2025-02-20','aktif'),
('AGT-0005','Abdullah Hakim (dummy)','L','Jl. Dahlia No. 5, Contoh Kota','081200000005','2025-03-05','aktif'),
('AGT-0006','Khadijah Nur (dummy)','P','Jl. Flamboyan No. 6, Contoh Kota','081200000006','2025-03-18','aktif'),
('AGT-0007','Yusuf Maulana (dummy)','L','Jl. Cempaka No. 7, Contoh Kota','081200000007','2025-04-02','nonaktif'),
('AGT-0008','Maryam Salsabila (dummy)','P','Jl. Teratai No. 8, Contoh Kota','081200000008','2025-04-22','aktif');

INSERT INTO simpanan (id_anggota, id_user, jenis_simpanan, nominal, tanggal_transaksi, keterangan) VALUES
(1,2,'anggota',      500000,'2025-01-10','Simpanan anggota awal'),
(2,2,'anggota',      500000,'2025-01-15','Simpanan anggota awal'),
(3,2,'anggota',      500000,'2025-02-01','Simpanan anggota awal'),
(4,2,'anggota',      500000,'2025-02-20','Simpanan anggota awal'),
(1,2,'santri',       100000,'2025-02-10','Setoran simpanan santri Februari'),
(1,2,'santri_smart', 100000,'2025-03-10','Setoran simpanan santri smart (S3) Maret'),
(2,2,'qurban_aqiqah',100000,'2025-02-15','Setoran simpanan qurban & aqiqah'),
(3,2,'santri',       100000,'2025-03-01','Setoran simpanan santri Maret'),
(2,2,'umum_sukarela',250000,'2025-03-20','Setoran simpanan umum/sukarela'),
(5,2,'anggota',      500000,'2025-03-05','Simpanan anggota awal'),
(6,2,'anggota',      500000,'2025-03-18','Simpanan anggota awal'),
(8,1,'anggota',      500000,'2025-04-22','Simpanan anggota awal');

-- Nilai margin & akad di bawah hanya CONTOH untuk pengujian, bukan ketentuan resmi koperasi.
INSERT INTO pembiayaan (id_anggota,id_user,tanggal_pengajuan,jumlah_pembiayaan,tenor,jenis_akad,margin_nominal,total_kewajiban,nominal_angsuran,status,tanggal_keputusan,id_user_keputusan) VALUES
(1,2,'2025-03-01', 5000000,8, 'Murabahah',  600000, 5600000, 700000,'berjalan','2025-03-03',1),
(2,2,'2025-02-01', 3000000,6, 'Murabahah',  360000, 3360000, 560000,'lunas',   '2025-02-03',1),
(3,2,'2025-04-10',10000000,10,'Murabahah', 1500000,11500000,1150000,'menunggu',NULL,NULL),
(4,2,'2025-04-12',20000000,12,'Murabahah', 3000000,23000000,1916666.67,'ditolak','2025-04-14',1);

INSERT INTO angsuran (id_pembiayaan,id_user,angsuran_ke,tanggal_bayar,nominal_bayar,sisa_kewajiban,status) VALUES
(1,2,1,'2025-04-03',700000,4900000,'belum_lunas'),
(1,2,2,'2025-05-03',700000,4200000,'belum_lunas'),
(1,2,3,'2025-06-03',700000,3500000,'belum_lunas'),
(2,2,1,'2025-03-03',560000,2800000,'belum_lunas'),
(2,2,2,'2025-04-03',560000,2240000,'belum_lunas'),
(2,2,3,'2025-05-03',560000,1680000,'belum_lunas'),
(2,2,4,'2025-06-03',560000,1120000,'belum_lunas'),
(2,2,5,'2025-07-03',560000, 560000,'belum_lunas'),
(2,2,6,'2025-08-03',560000,       0,'lunas');

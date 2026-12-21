-- Jalankan sekali pada database yang sudah terpasang untuk menambahkan
-- pilihan simpanan Haji & Umroh dan Idul Fitri.
ALTER TABLE simpanan
  MODIFY jenis_simpanan ENUM(
    'santri',
    'santri_smart',
    'qurban_aqiqah',
    'haji_umroh',
    'idul_fitri',
    'umum_sukarela',
    'anggota'
  ) NOT NULL;

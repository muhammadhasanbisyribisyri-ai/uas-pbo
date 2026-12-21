<div class="print-sheet">
  <div class="text-center border-bottom pb-3 mb-3" style="border-color:#0b6b3a!important;border-bottom-width:3px!important">
    <img
      src="<?= asset('img/logo-kopsyah-transparent.png') ?>"
      alt="Logo Kopsyah"
      class="logo-bukti"
    >
    <h4 class="mb-0 fw-bold text-green"><?= e(APP_CONFIG['app']['name']) ?></h4>
    <div class="fw-semibold">BUKTI PEMBAYARAN ANGSURAN</div>
  </div>

  <table class="table table-borderless table-sm mb-3">
    <tr><td width="38%" class="text-muted">No. Bukti</td><td class="fw-semibold">BYR-<?= sprintf('%06d', (int)$r['id_angsuran']) ?></td></tr>
    <tr><td class="text-muted">Tanggal Pembayaran</td><td><?= e(tgl_id($r['tanggal_bayar'])) ?></td></tr>
    <tr><td class="text-muted">Nama Anggota</td><td class="fw-semibold"><?= e($r['nama_anggota']) ?> (<?= e($r['kode_anggota']) ?>)</td></tr>
    <tr><td class="text-muted">No. Pembiayaan / Akad</td><td>#<?= (int)$r['id_pembiayaan'] ?> / <?= e($r['jenis_akad']) ?></td></tr>
    <tr><td class="text-muted">Angsuran ke</td><td><?= (int)$r['angsuran_ke'] ?> (tenor <?= (int)$r['tenor'] ?> bulan)</td></tr>
    <tr><td class="text-muted">Total Kewajiban</td><td><?= e(rupiah($r['total_kewajiban'])) ?></td></tr>
  </table>

  <div class="p-3 mb-3 summary-box">
    <div class="d-flex justify-content-between"><span>Jumlah dibayar</span><strong class="fs-5 text-green"><?= e(rupiah($r['nominal_bayar'])) ?></strong></div>
    <div class="d-flex justify-content-between"><span>Sisa kewajiban</span><strong><?= e(rupiah($r['sisa_kewajiban'])) ?></strong></div>
    <div class="d-flex justify-content-between"><span>Status</span>
      <strong><?= $r['status'] === 'lunas' ? 'LUNAS' : 'Belum lunas' ?></strong></div>
  </div>

  <div class="row text-center mt-5">
    <div class="col-6"><div class="mb-5 pb-3">Anggota</div><div class="border-top d-inline-block px-4 pt-1"><?= e($r['nama_anggota']) ?></div></div>
    <div class="col-6"><div class="mb-5 pb-3">Petugas</div><div class="border-top d-inline-block px-4 pt-1"><?= e($r['pencatat'] ?? '-') ?></div></div>
  </div>
  <p class="text-center text-muted small mt-4 mb-0">Dicetak pada <?= date('d-m-Y H:i') ?> &middot; Simpan bukti ini sebagai arsip.</p>

  <div class="no-print text-center mt-4 d-flex gap-2 justify-content-center">
    <button onclick="window.print()" class="btn btn-green"><i class="bi bi-printer"></i> Cetak</button>
    <a href="<?= url('pembiayaan/' . (int)$r['id_pembiayaan']) ?>" class="btn btn-outline-secondary">Detail Pembiayaan</a>
    <a href="<?= url('angsuran') ?>" class="btn btn-outline-secondary">Daftar Pembayaran</a>
  </div>
</div>

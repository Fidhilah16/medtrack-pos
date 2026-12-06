<?php
/**
 * HALAMAN 05: LAPORAN HARIAN & RESTOCK OTOMATIS (RESPONSIVE DESKTOP + EMPTY STATE)
 * Lokasi File: medtrack/laporan.php
 */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/components/layout/empty_state.php';

$storeId = 1;

$stmtSales = $pdo->prepare("
    SELECT
        COALESCE(total_omzet, 0) AS total_omzet,
        COALESCE(total_tunai, 0) AS total_tunai,
        COALESCE(total_qris, 0)  AS total_qris
    FROM v_daily_sales_summary
    WHERE store_id = ? AND sales_date = CURDATE()
");
$stmtSales->execute([$storeId]);
$sales = $stmtSales->fetch() ?: ['total_omzet' => 0, 'total_tunai' => 0, 'total_qris' => 0];

$stmtLow = $pdo->prepare("SELECT name, unit, stock, rack_location FROM v_medicine_inventory WHERE store_id = ? AND is_low_stock = 1 ORDER BY stock ASC");
$stmtLow->execute([$storeId]);
$lowStocks = $stmtLow->fetchAll();

$pageTitle = 'Laporan Harian — MedTrack';
$activePage = 'laporan';
include __DIR__ . '/components/layout/header.php';
?>

<div class="app-container">
  <header class="px-5 lg:px-8 py-4 bg-white border-b border-slate-200 flex items-center justify-between sticky top-0 z-30">
    <div>
      <h1 class="text-base font-extrabold text-slate-900">Laporan Harian</h1>
      <p class="text-xs text-slate-400">Rekap otomatis dari MySQL</p>
    </div>
    <span class="px-3 py-1 rounded-lg bg-emerald-50 text-emerald-700 text-xs font-extrabold">Live Sync</span>
  </header>

  <main class="app-main-content px-5 lg:px-8 py-5 lg:py-7">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
      
      <!-- Kolom Kiri: Ringkasan Pemasukan (5 Kolom di Desktop) -->
      <div class="lg:col-span-5 med-card p-5 space-y-4">
        <div class="flex items-center justify-between">
          <span class="text-xs font-bold text-slate-500">Total Pemasukan Hari Ini</span>
          <i class="fa-solid fa-chart-column text-teal-600"></i>
        </div>
        <p class="text-2xl lg:text-3xl font-extrabold text-slate-900">Rp <?= number_format($sales['total_omzet'], 0, ',', '.') ?></p>
        <div class="grid grid-cols-2 gap-3 pt-3 border-t border-slate-100 text-xs">
          <div class="bg-slate-50 rounded-xl p-3">
            <span class="text-[11px] text-slate-400 block">Tunai</span>
            <strong class="text-sm text-slate-800 font-extrabold">Rp <?= number_format($sales['total_tunai'], 0, ',', '.') ?></strong>
          </div>
          <div class="bg-slate-50 rounded-xl p-3">
            <span class="text-[11px] text-slate-400 block">QRIS</span>
            <strong class="text-sm text-teal-700 font-extrabold">Rp <?= number_format($sales['total_qris'], 0, ',', '.') ?></strong>
          </div>
        </div>
      </div>

      <!-- Kolom Kanan: Rekomendasi Restock & Fitur Lanjutan (7 Kolom di Desktop) -->
      <div class="lg:col-span-7 space-y-5">
        <div>
          <h2 class="text-xs font-extrabold text-slate-800 uppercase tracking-wider mb-3">Rekomendasi Restock Segera (&le; 10 Unit)</h2>
          <?php if (empty($lowStocks)): ?>
            <?php
              renderEmptyState(
                  'fa-boxes-packing',
                  'Belum Ada Daftar Restock',
                  'Semua stok obat saat ini dalam kondisi aman atau inventaris belum diisi.'
              );
            ?>
          <?php else: ?>
            <div class="space-y-2.5">
              <?php foreach ($lowStocks as $item): ?>
                <div class="med-card px-4 py-3.5 flex items-center justify-between gap-3">
                  <div class="min-w-0 flex-1">
                    <p class="text-xs font-bold text-slate-800 leading-snug break-words"><?= htmlspecialchars($item['name']) ?></p>
                    <p class="text-[11px] text-slate-400 mt-0.5">Lokasi: <?= htmlspecialchars($item['rack_location']) ?></p>
                  </div>
                  <span class="shrink-0 whitespace-nowrap px-3 py-1 rounded-lg bg-rose-50 text-rose-700 text-xs font-extrabold">
                    Sisa <?= $item['stock'] . ' ' . $item['unit'] ?>
                  </span>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>

        <!-- Contoh Tampilan Fitur dalam Tahap Pengembangan (Under Development State) -->
        <div>
          <h2 class="text-xs font-extrabold text-slate-800 uppercase tracking-wider mb-3">Export Laporan Bulanan (PDF / Excel)</h2>
          <?php
            renderEmptyState(
                'fa-screwdriver-wrench',
                'Fitur Sedang Dalam Tahap Pengembangan',
                'Modul unduh rekap bulanan ke format Excel dan PDF sedang disiapkan untuk pembaruan MedTrack berikutnya.',
                '',
                '',
                'Segera Hadir · v1.1'
            );
          ?>
        </div>
      </div>

    </div>
  </main>

  <?php include __DIR__ . '/components/layout/navbar.php'; ?>
</div>

</body>
</html>
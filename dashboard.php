<?php
/**
 * HALAMAN 02: BERANDA / DASHBOARD UTAMA (DINAMIS SESUAI USER AKTIF)
 * Lokasi File: medtrack/dashboard.php
 */
require_once __DIR__ . '/config/auth.php';
require_once __DIR__ . '/components/layout/empty_state.php';

// Ambil user aktif dari Session / Cookie Remember Me
$activeUser = getActiveUser($pdo);
$storeId = (int)$activeUser['store_id'];

// 1. Ringkasan Omzet Hari Ini
$stmtSales = $pdo->prepare("
    SELECT COALESCE(total_transactions, 0) AS total_tx, COALESCE(total_omzet, 0) AS total_omzet
    FROM v_daily_sales_summary
    WHERE store_id = ? AND sales_date = CURDATE()
");
$stmtSales->execute([$storeId]);
$sales = $stmtSales->fetch() ?: ['total_tx' => 0, 'total_omzet' => 0];

// 2. Jumlah Obat Hampir Expired (<= 30 hari)
$stmtExp = $pdo->prepare("SELECT COUNT(*) FROM v_medicine_inventory WHERE store_id = ? AND days_until_expired <= 30");
$stmtExp->execute([$storeId]);
$expiringCount = (int)$stmtExp->fetchColumn();

// 3. 5 Transaksi Terakhir
$stmtRecent = $pdo->prepare("
    SELECT invoice_number, total_items, total_amount, payment_method, DATE_FORMAT(created_at, '%H:%i') AS tx_time
    FROM transactions
    WHERE store_id = ?
    ORDER BY id DESC LIMIT 5
");
$stmtRecent->execute([$storeId]);
$recentTx = $stmtRecent->fetchAll();

$pageTitle = 'Beranda — MedTrack';
$activePage = 'dashboard';
include __DIR__ . '/components/layout/header.php';
?>

<div class="app-container">
  <!-- Top Header Dinamis -->
  <header class="px-5 lg:px-8 py-4 bg-white border-b border-slate-200 flex items-center justify-between sticky top-0 z-30">
    <div class="flex items-center gap-3">
      <div class="w-10 h-10 rounded-full bg-teal-50 border border-teal-200 text-teal-700 flex items-center justify-center text-base lg:hidden">
        <i class="fa-solid <?= htmlspecialchars($activeUser['avatar_icon']) ?>"></i>
      </div>
      <div>
        <p class="text-xs font-medium text-slate-400">Selamat Bertugas,</p>
        <h1 class="text-sm lg:text-base font-extrabold text-slate-900">
          <?= htmlspecialchars($activeUser['full_name']) ?> · <?= htmlspecialchars($activeUser['store_name']) ?>
        </h1>
      </div>
    </div>
    <div class="flex items-center gap-2">
      <a href="index.php?switch=1" title="Ganti Shift / Ganti User" class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold flex items-center gap-1.5 no-underline lg:hidden">
        <i class="fa-solid fa-repeat text-[11px]"></i>
        <span>Ganti</span>
      </a>
      <a href="stok.php?filter=expired" class="relative w-10 h-10 rounded-xl bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-700 no-underline">
        <i class="fa-solid fa-bell text-sm"></i>
        <?php if ($expiringCount > 0): ?>
          <span class="absolute -top-1 -right-1 w-4 h-4 rounded-full bg-rose-600 text-white text-[10px] font-extrabold flex items-center justify-center">
            <?= $expiringCount ?>
          </span>
        <?php endif; ?>
      </a>
    </div>
  </header>

  <!-- Konten Utama -->
  <main class="app-main-content px-5 lg:px-8 py-5 lg:py-7 space-y-6">
    
    <!-- Grid Atas: Metrik & Banner Kasir -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
      <div class="lg:col-span-7 grid grid-cols-2 gap-4">
        <div class="med-card p-5 flex flex-col justify-between">
          <div class="flex items-center justify-between mb-2">
            <span class="text-xs font-semibold text-slate-500">Omzet Hari Ini</span>
            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
          </div>
          <div>
            <p class="text-lg lg:text-2xl font-extrabold text-slate-900">Rp <?= number_format($sales['total_omzet'], 0, ',', '.') ?></p>
            <p class="text-[11px] font-semibold text-emerald-600 mt-1">Sinkronisasi MySQL</p>
          </div>
        </div>

        <div class="med-card p-5 flex flex-col justify-between">
          <div class="flex items-center justify-between mb-2">
            <span class="text-xs font-semibold text-slate-500">Total Transaksi</span>
            <span class="w-2.5 h-2.5 rounded-full bg-teal-500"></span>
          </div>
          <div>
            <p class="text-lg lg:text-2xl font-extrabold text-slate-900"><?= $sales['total_tx'] ?> Nota</p>
            <p class="text-[11px] font-medium text-slate-400 mt-1">Hari ini</p>
          </div>
        </div>
      </div>

      <!-- Banner Kasir Cepat -->
      <div class="lg:col-span-5 bg-gradient-to-r from-teal-600 to-teal-700 rounded-2xl p-5 text-white shadow-sm flex flex-col justify-between">
        <div class="flex items-center justify-between mb-3.5">
          <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-teal-100">Kasir Kilat</span>
            <h2 class="text-lg font-extrabold leading-snug">Layani Pembeli Sekarang</h2>
          </div>
          <div class="w-11 h-11 rounded-xl bg-white/15 flex items-center justify-center text-xl">
            <i class="fa-solid fa-cash-register"></i>
          </div>
        </div>
        <a href="kasir.php" class="w-full h-11 bg-white text-teal-700 hover:bg-teal-50 text-xs font-extrabold rounded-xl flex items-center justify-center gap-2 no-underline shadow-2xs">
          <i class="fa-solid fa-plus"></i>
          <span>Catat Penjualan Baru</span>
        </a>
      </div>
    </div>

    <!-- Peringatan Obat Hampir Expired -->
    <?php if ($expiringCount > 0): ?>
      <a href="stok.php?filter=expired" class="bg-rose-50 border border-rose-200 rounded-2xl p-4 flex items-center justify-between no-underline">
        <div class="flex items-center gap-3.5">
          <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center text-base shrink-0">
            <i class="fa-solid fa-triangle-exclamation"></i>
          </div>
          <div>
            <span class="text-xs font-extrabold text-rose-700 block"><?= $expiringCount ?> Obat Hampir Expired</span>
            <p class="text-[11px] text-rose-600 mt-0.5">Masa berlaku &lt; 30 hari · Klik untuk cek rak</p>
          </div>
        </div>
        <i class="fa-solid fa-chevron-right text-rose-400 text-xs"></i>
      </a>
    <?php endif; ?>

    <!-- Transaksi Terakhir -->
    <div>
      <div class="flex items-center justify-between mb-3">
        <h3 class="text-xs font-extrabold text-slate-800 uppercase tracking-wider">Transaksi Terakhir</h3>
        <a href="laporan.php" class="text-xs font-bold text-teal-600 no-underline">Lihat Laporan</a>
      </div>

      <?php if (empty($recentTx)): ?>
        <?php
          renderEmptyState(
              'fa-receipt',
              'Belum Ada Transaksi Hari Ini',
              'Database penjualan masih kosong. Mulai catat transaksi pembeli pertama melalui menu Kasir Cepat.',
              'Buka Kasir Sekarang',
              'kasir.php'
          );
        ?>
      <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
          <?php foreach ($recentTx as $tx): ?>
            <div class="med-card px-4 py-3.5 flex items-center justify-between">
              <div>
                <p class="text-xs font-bold text-slate-800"><?= htmlspecialchars($tx['invoice_number']) ?> · <?= $tx['total_items'] ?> Item</p>
                <p class="text-[11px] text-slate-400">Pukul <?= $tx['tx_time'] ?> · <?= $tx['payment_method'] ?></p>
              </div>
              <span class="text-xs font-extrabold text-emerald-600">+Rp <?= number_format($tx['total_amount'], 0, ',', '.') ?></span>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </main>

  <?php include __DIR__ . '/components/layout/navbar.php'; ?>
</div>

</body>
</html>
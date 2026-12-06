<?php
/**
 * HALAMAN 04: MANAJEMEN STOK & KEDALUWARSA (RESPONSIVE DESKTOP + EMPTY STATE)
 * Lokasi File: medtrack/stok.php
 */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/components/layout/empty_state.php';

$filter = $_GET['filter'] ?? 'all';
$sql = "SELECT * FROM v_medicine_inventory WHERE store_id = 1";
if ($filter === 'expired') {
    $sql .= " AND days_until_expired <= 30";
} elseif ($filter === 'low') {
    $sql .= " AND is_low_stock = 1";
}
$sql .= " ORDER BY days_until_expired ASC, name ASC";

$stmt = $pdo->query($sql);
$medicines = $stmt->fetchAll();

$pageTitle = 'Stok & Kedaluwarsa — MedTrack';
$activePage = 'stok';
include __DIR__ . '/components/layout/header.php';
?>

<div class="app-container" x-data="stokPage()">
  <!-- Header & Filter Tabs -->
  <header class="px-5 lg:px-8 py-4 bg-white border-b border-slate-200 sticky top-0 z-30 space-y-3">
    <div class="flex items-center justify-between">
      <h1 class="text-base font-extrabold text-slate-900">Stok &amp; Kedaluwarsa</h1>
      <button @click="openModal = true" class="px-4 py-2 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold flex items-center gap-1.5 cursor-pointer">
        <i class="fa-solid fa-plus"></i>
        <span>Stok Masuk</span>
      </button>
    </div>

    <div class="flex items-center gap-2">
      <a href="stok.php?filter=all" class="px-3.5 py-1.5 rounded-xl text-xs font-bold no-underline <?= $filter === 'all' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600' ?>">Semua</a>
      <a href="stok.php?filter=expired" class="px-3.5 py-1.5 rounded-xl text-xs font-bold no-underline <?= $filter === 'expired' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600' ?>">Hampir Expired</a>
      <a href="stok.php?filter=low" class="px-3.5 py-1.5 rounded-xl text-xs font-bold no-underline <?= $filter === 'low' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600' ?>">Stok Menipis</a>
    </div>
  </header>

  <!-- Daftar Stok Obat -->
  <main class="app-main-content px-5 lg:px-8 py-5">
    <?php if (empty($medicines)): ?>
      <?php
        if ($filter === 'expired') {
            renderEmptyState('fa-shield-heart', 'Tidak Ada Obat Hampir Expired', 'Semua obat di etalase memiliki masa berlaku lebih dari 30 hari.');
        } elseif ($filter === 'low') {
            renderEmptyState('fa-circle-check', 'Semua Stok Aman', 'Tidak ada obat yang jumlahnya di bawah batas minimum restock.');
        } else {
            renderEmptyState('fa-box-open', 'Tabel Stok Obat Masih Kosong', 'Database inventaris masih baru. Klik tombol "+ Stok Masuk" di pojok kanan atas untuk menambahkan data obat pertama Anda.');
        }
      ?>
    <?php else: ?>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3.5">
        <?php foreach ($medicines as $med): ?>
          <?php
            $badgeClass = 'bg-emerald-50 text-emerald-700 border-emerald-200';
            $badgeText  = 'ED: ' . $med['expired_date'];
            if ($med['expiry_status'] === 'KRITIS') {
                $badgeClass = 'bg-rose-100 text-rose-700 border-rose-200';
                $badgeText  = 'KRITIS · ' . $med['days_until_expired'] . 'h';
            } elseif ($med['expiry_status'] === 'SEGERA') {
                $badgeClass = 'bg-amber-100 text-amber-700 border-amber-200';
                $badgeText  = 'SEGERA · ' . $med['days_until_expired'] . 'h';
            }
          ?>
          <div class="med-card p-4 flex items-center justify-between">
            <div>
              <h2 class="text-sm font-extrabold text-slate-900"><?= htmlspecialchars($med['name']) ?></h2>
              <p class="text-xs text-slate-500 mt-0.5">
                Sisa: <strong class="<?= $med['is_low_stock'] ? 'text-rose-600' : 'text-slate-800' ?>"><?= $med['stock'] . ' ' . $med['unit'] ?></strong> · <?= htmlspecialchars($med['rack_location']) ?>
              </p>
              <p class="text-xs font-bold text-slate-700 mt-1">Rp <?= number_format($med['sell_price'], 0, ',', '.') ?></p>
            </div>

            <span class="px-3 py-1 rounded-lg border text-[11px] font-extrabold <?= $badgeClass ?>">
              <?= $badgeText ?>
            </span>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </main>

  <!-- Modal Input Stok Baru -->
  <div x-show="openModal" x-cloak class="fixed inset-0 bg-slate-900/50 z-50 flex items-end sm:items-center justify-center p-0 sm:p-4">
    <div @click.away="openModal = false" class="w-full max-w-md bg-white rounded-t-3xl sm:rounded-3xl p-6 space-y-4 shadow-xl">
      <div class="flex items-center justify-between border-b border-slate-100 pb-3">
        <h3 class="text-base font-extrabold text-slate-900">Input Stok Obat Baru</h3>
        <button @click="openModal = false" class="text-xs font-bold text-slate-400 cursor-pointer">Tutup</button>
      </div>

      <div class="space-y-3 text-xs">
        <div>
          <label class="block font-bold text-slate-600 mb-1">Nama Obat &amp; Dosis</label>
          <input x-model="form.name" type="text" placeholder="Contoh: Antasida Doen Tablet" class="w-full h-11 bg-slate-50 border border-slate-200 rounded-xl px-3.5 font-medium" />
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block font-bold text-slate-600 mb-1">Jumlah Masuk</label>
            <input x-model.number="form.stock" type="number" class="w-full h-11 bg-slate-50 border border-slate-200 rounded-xl px-3.5 font-medium" />
          </div>
          <div>
            <label class="block font-bold text-slate-600 mb-1">Harga Jual (Rp)</label>
            <input x-model.number="form.sell_price" type="number" class="w-full h-11 bg-slate-50 border border-slate-200 rounded-xl px-3.5 font-medium" />
          </div>
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block font-bold text-slate-600 mb-1">Tanggal Kedaluwarsa</label>
            <input x-model="form.expired_date" type="date" class="w-full h-11 bg-slate-50 border border-slate-200 rounded-xl px-3 font-medium" />
          </div>
          <div>
            <label class="block font-bold text-slate-600 mb-1">Lokasi Rak</label>
            <input x-model="form.rack_location" type="text" class="w-full h-11 bg-slate-50 border border-slate-200 rounded-xl px-3.5 font-medium" />
          </div>
        </div>
      </div>

      <button @click="saveStock()" class="w-full h-12 bg-teal-600 text-white text-xs font-extrabold rounded-xl cursor-pointer">
        Simpan ke Database
      </button>
    </div>
  </div>

  <?php include __DIR__ . '/components/layout/navbar.php'; ?>
</div>

<script>
  function stokPage() {
    return {
      openModal: false,
      form: {
        name: '',
        stock: 20,
        sell_price: 8000,
        rack_location: 'Rak A3',
        expired_date: new Date(Date.now() + 180 * 86400000).toISOString().split('T')[0]
      },
      async saveStock() {
        if (!this.form.name.trim()) return;
        const res = await fetch('api/medtrack_api.php?action=add_stock', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(this.form)
        });
        const data = await res.json();
        if (data.status === 'success') {
          window.location.reload();
        }
      }
    };
  }
</script>

</body>
</html>
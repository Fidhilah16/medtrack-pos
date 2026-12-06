<?php
/**
 * HALAMAN 03: KASIR CEPAT & PEMBAYARAN (RESPONSIVE DESKTOP + EMPTY STATE)
 * Lokasi File: medtrack/kasir.php
 */
require_once __DIR__ . '/config/database.php';

$stmt = $pdo->prepare("
    SELECT id, barcode, name, unit, stock, CAST(sell_price AS UNSIGNED) AS price, rack_location, days_until_expired
    FROM v_medicine_inventory
    WHERE store_id = 1
    ORDER BY name ASC
");
$stmt->execute();
$medicinesJson = json_encode($stmt->fetchAll(), JSON_UNESCAPED_UNICODE);

$pageTitle = 'Kasir Cepat — MedTrack';
$activePage = 'kasir';
include __DIR__ . '/components/layout/header.php';
?>

<div class="app-container" x-data="kasirPage(<?= htmlspecialchars($medicinesJson, ENT_QUOTES, 'UTF-8') ?>)">
  <!-- Header -->
  <header class="px-5 lg:px-8 py-4 bg-white border-b border-slate-200 sticky top-0 z-30 space-y-3">
    <div class="flex items-center justify-between">
      <div class="flex items-center gap-3">
        <a href="dashboard.php" class="w-9 h-9 rounded-xl bg-slate-100 flex items-center justify-center text-slate-700 no-underline lg:hidden">
          <i class="fa-solid fa-arrow-left text-xs"></i>
        </a>
        <h1 class="text-base font-extrabold text-slate-900">Kasir Cepat</h1>
      </div>
      <button @click="simulateScan()" :disabled="medicines.length === 0" class="px-3.5 py-2 rounded-xl bg-teal-50 border border-teal-200 text-teal-700 disabled:opacity-40 text-xs font-bold flex items-center gap-1.5 cursor-pointer">
        <i class="fa-solid fa-barcode"></i>
        <span>Simulasi Scan</span>
      </button>
    </div>

    <!-- Input Pencarian -->
    <div class="relative max-w-xl">
      <input
        type="text"
        x-model="searchQuery"
        placeholder="Ketik nama obat atau kode barcode..."
        class="w-full h-11 bg-slate-100 border border-slate-200 rounded-xl pl-10 pr-4 text-xs font-medium text-slate-800 focus:outline-none focus:border-teal-600 focus:bg-white transition"
      />
      <i class="fa-solid fa-magnifying-glass text-xs text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
    </div>
  </header>

  <!-- Daftar Obat & Empty State -->
  <main class="app-main-content px-5 lg:px-8 py-5 pb-28">
    
    <!-- Empty State 1: Database Obat Masih Benar-Benar Kosong -->
    <template x-if="medicines.length === 0">
      <div class="med-card p-8 text-center flex flex-col items-center justify-center my-4">
        <div class="w-16 h-16 rounded-2xl bg-teal-50 border border-teal-100 text-teal-600 flex items-center justify-center text-2xl mb-4">
          <i class="fa-solid fa-pills"></i>
        </div>
        <h3 class="text-sm font-extrabold text-slate-900 mb-1">Katalog Obat Masih Kosong</h3>
        <p class="text-xs text-slate-500 leading-relaxed max-w-xs mb-4">
          Belum ada data obat di database. Tambahkan stok obat terlebih dahulu agar dapat melakukan transaksi kasir.
        </p>
        <a href="stok.php" class="px-5 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-extrabold inline-flex items-center gap-2 no-underline">
          <i class="fa-solid fa-plus text-[11px]"></i>
          <span>Input Obat Pertama</span>
        </a>
      </div>
    </template>

    <!-- Empty State 2: Pencarian Tidak Ditemukan -->
    <template x-if="medicines.length > 0 && filteredMedicines.length === 0">
      <div class="med-card p-8 text-center flex flex-col items-center justify-center my-4">
        <div class="w-14 h-14 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center text-xl mb-3">
          <i class="fa-solid fa-magnifying-glass"></i>
        </div>
        <h3 class="text-sm font-extrabold text-slate-900 mb-1">Obat Tidak Ditemukan</h3>
        <p class="text-xs text-slate-500">Tidak ada obat yang cocok dengan kata kunci "<strong x-text="searchQuery"></strong>".</p>
      </div>
    </template>

    <!-- Grid Kartu Obat (1 Kolom di HP, 2-3 Kolom di Desktop) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3.5" x-show="filteredMedicines.length > 0">
      <template x-for="med in filteredMedicines" :key="med.id">
        <div class="bg-white rounded-2xl p-4 flex items-center justify-between gap-3 border transition"
             :class="getQty(med.id) > 0 ? 'border-teal-500 ring-1 ring-teal-500/20' : 'border-slate-200'">
          <div class="min-w-0 flex-1">
            <!-- Badge ED Dekat ditaruh rapi di atas jika nama panjang, atau sejajar tanpa terlipat -->
            <div x-show="med.days_until_expired <= 30" class="mb-1">
              <span class="inline-block whitespace-nowrap px-2 py-0.5 rounded bg-amber-100 text-amber-700 text-[10px] font-extrabold leading-none">
                ED Dekat
              </span>
            </div>
            <h2 class="text-sm font-extrabold text-slate-900 leading-snug break-words" x-text="med.name"></h2>
            <p class="text-xs text-slate-500 mt-1">
              Stok: <strong class="text-slate-700" x-text="med.stock + ' ' + med.unit"></strong> · <span x-text="med.rack_location"></span>
            </p>
            <p class="text-sm font-extrabold text-teal-700 mt-1" x-text="formatRupiah(med.price)"></p>
          </div>

          <div class="flex items-center gap-2 shrink-0">
            <template x-if="getQty(med.id) > 0">
              <div class="flex items-center gap-2">
                <button @click="updateCart(med, -1)" class="w-9 h-9 rounded-xl bg-slate-100 text-slate-800 font-extrabold text-sm cursor-pointer">-</button>
                <span class="text-xs font-extrabold w-5 text-center" x-text="getQty(med.id)"></span>
              </div>
            </template>
            <button @click="updateCart(med, 1)" :disabled="med.stock <= 0" class="w-9 h-9 rounded-xl bg-teal-600 disabled:bg-slate-300 text-white font-extrabold text-sm cursor-pointer">+</button>
          </div>
        </div>
      </template>
    </div>
  </main>

  <!-- Bar Checkout Melayang -->
  <div x-show="totalItems > 0" x-cloak class="kasir-checkout-bar px-5 lg:px-8 py-3.5 shadow-md">
    <div class="max-w-[1120px] mx-auto flex items-center justify-between gap-3">
      <div>
        <p class="text-xs font-semibold text-slate-500"><span x-text="totalItems"></span> Item dipilih</p>
        <p class="text-base font-extrabold text-slate-900" x-text="formatRupiah(totalPrice)"></p>
      </div>
      <button @click="openCheckoutModal()" class="h-11 px-6 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-extrabold flex items-center gap-2 cursor-pointer">
        <span>Lanjut Bayar</span>
        <i class="fa-solid fa-arrow-right text-xs"></i>
      </button>
    </div>
  </div>

  <!-- Modal Konfirmasi Pembayaran -->
  <div x-show="checkoutModal" x-cloak class="fixed inset-0 bg-slate-900/50 z-50 flex items-end sm:items-center justify-center p-0 sm:p-4">
    <div @click.away="checkoutModal = false" class="w-full max-w-md bg-white rounded-t-3xl sm:rounded-3xl p-6 space-y-4 shadow-xl">
      <div class="flex items-center justify-between border-b border-slate-100 pb-3">
        <h3 class="text-base font-extrabold text-slate-900">Konfirmasi Pembayaran</h3>
        <button @click="checkoutModal = false" class="text-xs font-bold text-slate-400 cursor-pointer">Batal</button>
      </div>

      <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4 text-center">
        <span class="text-xs text-slate-500">Total Tagihan</span>
        <p class="text-2xl font-extrabold text-slate-900 mt-0.5" x-text="formatRupiah(totalPrice)"></p>
      </div>

      <div class="grid grid-cols-2 gap-2.5">
        <button @click="paymentMethod = 'TUNAI'" :class="paymentMethod === 'TUNAI' ? 'border-2 border-teal-600 bg-teal-50 text-teal-800 font-extrabold' : 'border border-slate-200 text-slate-600 font-bold'" class="h-11 rounded-xl text-xs cursor-pointer">
          Tunai
        </button>
        <button @click="paymentMethod = 'QRIS'" :class="paymentMethod === 'QRIS' ? 'border-2 border-teal-600 bg-teal-50 text-teal-800 font-extrabold' : 'border border-slate-200 text-slate-600 font-bold'" class="h-11 rounded-xl text-xs cursor-pointer">
          QRIS
        </button>
      </div>

      <div x-show="paymentMethod === 'TUNAI'" class="space-y-2.5 text-xs">
        <div class="flex justify-between font-bold">
          <span>Uang Diterima:</span>
          <span class="text-teal-700" x-text="formatRupiah(cashReceived)"></span>
        </div>
        <div class="grid grid-cols-3 gap-2">
          <button @click="cashReceived = totalPrice" class="py-2 rounded-lg bg-slate-100 font-bold cursor-pointer">Uang Pas</button>
          <button @click="cashReceived = 20000" class="py-2 rounded-lg bg-slate-100 font-bold cursor-pointer">Rp 20.000</button>
          <button @click="cashReceived = 50000" class="py-2 rounded-lg bg-slate-100 font-bold cursor-pointer">Rp 50.000</button>
        </div>
        <div class="flex justify-between pt-2 border-t border-slate-100">
          <span class="text-slate-500">Kembalian:</span>
          <strong class="text-emerald-600" x-text="formatRupiah(Math.max(0, cashReceived - totalPrice))"></strong>
        </div>
      </div>

      <button @click="submitOrder()" :disabled="isSubmitting" class="w-full h-12 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold rounded-xl cursor-pointer">
        <span x-text="isSubmitting ? 'Menyimpan...' : 'Selesaikan & Potong Stok'"></span>
      </button>
    </div>
  </div>

  <!-- Toast -->
  <div x-show="toast !== ''" x-cloak class="fixed top-5 left-1/2 -translate-x-1/2 z-50 bg-slate-900 text-white text-xs font-semibold px-4 py-2 rounded-full shadow-lg" x-text="toast"></div>

  <?php include __DIR__ . '/components/layout/navbar.php'; ?>
</div>

<script>
  function kasirPage(initialMedicines) {
    return {
      medicines: initialMedicines,
      searchQuery: '',
      cart: {},
      checkoutModal: false,
      paymentMethod: 'TUNAI',
      cashReceived: 0,
      isSubmitting: false,
      toast: '',

      formatRupiah(num) {
        return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
      },
      showToast(msg) {
        this.toast = msg;
        setTimeout(() => this.toast = '', 2400);
      },
      get filteredMedicines() {
        const q = this.searchQuery.toLowerCase();
        return this.medicines.filter(m => m.name.toLowerCase().includes(q) || (m.barcode && m.barcode.includes(q)));
      },
      getQty(id) {
        return this.cart[id] || 0;
      },
      updateCart(med, delta) {
        const next = (this.cart[med.id] || 0) + delta;
        if (next > med.stock) {
          this.showToast('Stok maksimal tercapai!');
          return;
        }
        if (next <= 0) delete this.cart[med.id];
        else this.cart[med.id] = next;
        this.cart = { ...this.cart };
      },
      simulateScan() {
        if (this.medicines.length > 0) {
          this.updateCart(this.medicines[0], 1);
          this.showToast('Scan: ' + this.medicines[0].name + ' (+1)');
        }
      },
      get cartList() {
        return Object.entries(this.cart).map(([id, qty]) => {
          const med = this.medicines.find(m => Number(m.id) === Number(id));
          return med ? { ...med, qty } : null;
        }).filter(Boolean);
      },
      get totalItems() {
        return this.cartList.reduce((s, i) => s + i.qty, 0);
      },
      get totalPrice() {
        return this.cartList.reduce((s, i) => s + (i.price * i.qty), 0);
      },
      openCheckoutModal() {
        this.cashReceived = this.totalPrice;
        this.checkoutModal = true;
      },
      async submitOrder() {
        if (this.isSubmitting) return;
        this.isSubmitting = true;
        try {
          const res = await fetch('api/medtrack_api.php?action=checkout', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
              items: this.cartList.map(i => ({ id: i.id, qty: i.qty })),
              payment_method: this.paymentMethod,
              cash_received: this.cashReceived
            })
          });
          const data = await res.json();
          if (data.status === 'success') {
            window.location.href = 'dashboard.php';
          } else {
            this.showToast(data.message || 'Gagal menyimpan');
          }
        } catch (e) {
          this.showToast('Koneksi gagal');
        } finally {
          this.isSubmitting = false;
        }
      }
    };
  }
</script>

</body>
</html>
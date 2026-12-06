<?php
/**
 * HALAMAN 01: PILIH PROFIL PENGELOLA & REMEMBER ME (TANPA KETIK USERNAME/PASSWORD)
 * Lokasi File: medtrack/index.php
 */
require_once __DIR__ . '/config/auth.php';

// Jika ingin ganti shift (?switch=1), hapus cookie lama
if (isset($_GET['switch'])) {
    switchUserLogout();
    header('Location: index.php');
    exit;
}

// Cek apakah sudah ada cookie Remember Me aktif -> langsung masuk ke dashboard!
$existingUser = getActiveUser($pdo, false);
if ($existingUser) {
    header('Location: dashboard.php');
    exit;
}

$errorMsg = '';

// Proses verifikasi PIN saat profil diklik
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selectedUserId = (int)($_POST['user_id'] ?? 0);
    $pinInput = trim($_POST['pin_code'] ?? '');

    $stmtCheck = $pdo->prepare("SELECT id, pin_code FROM store_users WHERE id = ? AND is_active = 1");
    $stmtCheck->execute([$selectedUserId]);
    $targetUser = $stmtCheck->fetch();

    if ($targetUser && $targetUser['pin_code'] === $pinInput) {
        loginWithRememberMe((int)$targetUser['id']);
        header('Location: dashboard.php');
        exit;
    } else {
        $errorMsg = 'PIN salah! Silakan coba lagi.';
    }
}

// Ambil daftar user terdaftar di toko
$stmtUsers = $pdo->query("SELECT id, full_name, role_label, avatar_icon FROM store_users WHERE store_id = 1 AND is_active = 1 ORDER BY id ASC");
$users = $stmtUsers->fetchAll();

$stmtStore = $pdo->query("SELECT store_name FROM stores WHERE id = 1");
$store = $stmtStore->fetch() ?: ['store_name' => 'Toko Obat Syifa'];

$pageTitle = 'Pilih Pengelola — MedTrack';
include __DIR__ . '/components/layout/header.php';
?>

<div class="app-container bg-white justify-between px-6 py-8 !pb-8 !pl-6" x-data="{ selectedUser: null, pin: '' }">
  <!-- Header Logo -->
  <div class="max-w-md mx-auto w-full flex items-center justify-between">
    <div class="flex items-center gap-2.5">
      <div class="w-10 h-10 rounded-xl bg-teal-600 text-white flex items-center justify-center shadow-xs">
        <i class="fa-solid fa-pills text-lg"></i>
      </div>
      <div>
        <span class="text-lg font-extrabold tracking-tight text-slate-900 block leading-none">MedTrack</span>
        <span class="text-[11px] font-semibold text-teal-600"><?= htmlspecialchars($store['store_name']) ?></span>
      </div>
    </div>
    <span class="text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-3 py-1 rounded-full">Auto-Login 30 Hari</span>
  </div>

  <!-- Pilihan Profil Pengelola -->
  <div class="max-w-md mx-auto w-full my-auto py-6 space-y-5">
    <div class="text-center">
      <h1 class="text-xl font-extrabold text-slate-900">Siapa yang Bertugas Hari Ini?</h1>
      <p class="text-xs text-slate-500 mt-1">Pilih profil Anda. Perangkat ini akan mengingat sesi Anda selama 30 hari.</p>
    </div>

    <?php if ($errorMsg !== ''): ?>
      <div class="bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold px-4 py-3 rounded-xl text-center">
        <?= htmlspecialchars($errorMsg) ?>
      </div>
    <?php endif; ?>

    <!-- Daftar Kartu User dari Database -->
    <div class="space-y-2.5">
      <?php foreach ($users as $u): ?>
        <button type="button"
                @click="selectedUser = { id: <?= $u['id'] ?>, name: '<?= htmlspecialchars($u['full_name'], ENT_QUOTES) ?>' }; pin = ''"
                class="w-full med-card p-4 flex items-center justify-between hover:border-teal-500 cursor-pointer text-left transition">
          <div class="flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-full bg-teal-50 border border-teal-200 text-teal-700 flex items-center justify-center text-base">
              <i class="fa-solid <?= htmlspecialchars($u['avatar_icon']) ?>"></i>
            </div>
            <div>
              <p class="text-sm font-extrabold text-slate-900"><?= htmlspecialchars($u['full_name']) ?></p>
              <p class="text-xs text-slate-500"><?= htmlspecialchars($u['role_label']) ?></p>
            </div>
          </div>
          <span class="px-3 py-1.5 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">Pilih &rarr;</span>
        </button>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Footer Info -->
  <div class="max-w-md mx-auto w-full text-center text-[11px] text-slate-400">
    PIN Default Demo: Ibu Wulan (<strong>1234</strong>) · Mas Andi (<strong>2222</strong>) · Mbak Sari (<strong>3333</strong>)
  </div>

  <!-- Modal Verifikasi PIN 4 Digit -->
  <div x-show="selectedUser !== null" x-cloak class="fixed inset-0 bg-slate-900/50 z-50 flex items-center justify-center p-4">
    <form method="POST" @click.away="selectedUser = null" class="w-full max-w-xs bg-white rounded-3xl p-6 space-y-4 shadow-xl text-center">
      <input type="hidden" name="user_id" :value="selectedUser?.id" />
      <div class="w-12 h-12 rounded-2xl bg-teal-50 text-teal-600 mx-auto flex items-center justify-center text-lg">
        <i class="fa-solid fa-lock"></i>
      </div>
      <div>
        <h3 class="text-base font-extrabold text-slate-900" x-text="'Halo, ' + selectedUser?.name"></h3>
        <p class="text-xs text-slate-500 mt-0.5">Masukkan PIN 4 digit untuk membuka kasir</p>
      </div>

      <input type="password" name="pin_code" x-model="pin" maxlength="6" inputmode="numeric" required autofocus
             placeholder="••••"
             class="w-full h-12 bg-slate-100 border border-slate-200 rounded-xl text-center text-lg font-extrabold tracking-[0.5em] focus:outline-none focus:border-teal-600" />

      <div class="flex items-center justify-center gap-2 text-[11px] text-emerald-700 font-semibold">
        <i class="fa-solid fa-circle-check"></i>
        <span>Tetap masuk di perangkat ini (30 hari)</span>
      </div>

      <button type="submit" class="med-btn-primary w-full text-xs cursor-pointer">
        Masuk Sekarang
      </button>
    </form>
  </div>
</div>

</body>
</html>
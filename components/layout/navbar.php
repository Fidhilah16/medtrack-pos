<?php
/**
 * KOMPONEN NAVIGASI ADAPTIF (Mobile Bottom Bar + Desktop Left Sidebar Dinamis)
 * Lokasi File: medtrack/components/layout/navbar.php
 */
$activePage = $activePage ?? 'dashboard';
$userName   = $activeUser['full_name'] ?? 'Pengelola';
$userRole   = $activeUser['role_label'] ?? 'Kasir Toko';
$userAvatar = $activeUser['avatar_icon'] ?? 'fa-user-nurse';

$menus = [
    'dashboard' => ['label' => 'Beranda', 'icon' => 'fa-house',         'url' => 'dashboard.php'],
    'kasir'     => ['label' => 'Kasir',   'icon' => 'fa-cash-register', 'url' => 'kasir.php'],
    'stok'      => ['label' => 'Stok',    'icon' => 'fa-boxes-stacked', 'url' => 'stok.php'],
    'laporan'   => ['label' => 'Laporan', 'icon' => 'fa-chart-column',  'url' => 'laporan.php'],
];
?>

<!-- 1. BOTTOM NAVIGATION BAR (Muncul di Layar HP < 1024px) -->
<nav class="bottom-nav px-3">
  <?php foreach ($menus as $key => $menu): ?>
    <?php $isActive = ($activePage === $key); ?>
    <a href="<?= $menu['url'] ?>"
       class="flex flex-col items-center justify-center gap-1 py-2 px-3 rounded-xl no-underline transition <?= $isActive ? 'text-teal-600 font-extrabold' : 'text-slate-400 font-semibold hover:text-slate-700' ?>">
      <i class="fa-solid <?= $menu['icon'] ?> text-base"></i>
      <span class="text-[11px]"><?= $menu['label'] ?></span>
    </a>
  <?php endforeach; ?>
</nav>

<!-- 2. DESKTOP SIDEBAR NAVIGATION (Muncul di Layar Laptop/PC >= 1024px) -->
<aside class="desktop-sidebar">
  <div>
    <!-- Brand Logo -->
    <div class="flex items-center gap-3 px-3 pb-6 mb-4 border-b border-slate-100">
      <div class="w-10 h-10 rounded-xl bg-teal-600 text-white flex items-center justify-center shadow-xs">
        <i class="fa-solid fa-pills text-lg"></i>
      </div>
      <div>
        <span class="text-base font-extrabold tracking-tight text-slate-900 block leading-none">MedTrack</span>
        <span class="text-[11px] font-semibold text-teal-600">Smart Pharmacy POS</span>
      </div>
    </div>

    <!-- Menu Links -->
    <div class="space-y-1.5">
      <?php foreach ($menus as $key => $menu): ?>
        <?php $isActive = ($activePage === $key); ?>
        <a href="<?= $menu['url'] ?>"
           class="flex items-center gap-3.5 px-4 py-3 rounded-xl text-xs no-underline transition <?= $isActive ? 'bg-teal-50 text-teal-700 font-extrabold border border-teal-200/70' : 'text-slate-600 font-semibold hover:bg-slate-50' ?>">
          <i class="fa-solid <?= $menu['icon'] ?> w-4 text-center text-sm <?= $isActive ? 'text-teal-600' : 'text-slate-400' ?>"></i>
          <span><?= $menu['label'] ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Footer Profil Toko Dinamis di Sidebar -->
  <div class="bg-slate-50 border border-slate-200/80 rounded-2xl p-3.5 flex items-center justify-between">
    <div class="flex items-center gap-2.5">
      <div class="w-9 h-9 rounded-full bg-teal-100 text-teal-700 flex items-center justify-center text-sm">
        <i class="fa-solid <?= htmlspecialchars($userAvatar) ?>"></i>
      </div>
      <div>
        <p class="text-xs font-extrabold text-slate-800 leading-tight"><?= htmlspecialchars($userName) ?></p>
        <p class="text-[10px] text-slate-500"><?= htmlspecialchars($userRole) ?></p>
      </div>
    </div>
    <a href="index.php?switch=1" title="Ganti Shift / Ganti User" class="text-slate-400 hover:text-teal-600 p-1.5">
      <i class="fa-solid fa-repeat text-xs"></i>
    </a>
  </div>
</aside>
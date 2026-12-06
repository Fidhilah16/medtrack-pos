<?php
/**
 * KOMPONEN REUSABLE: EMPTY STATE & UNDER DEVELOPMENT STATE
 * Lokasi File: medtrack/components/layout/empty_state.php
 *
 * Cara pakai:
 * renderEmptyState('fa-box-open', 'Belum Ada Data Obat', 'Deskripsi...', 'Tambah Obat', 'stok.php');
 */
function renderEmptyState(
    string $icon = 'fa-folder-open',
    string $title = 'Data Masih Kosong',
    string $description = 'Belum ada catatan yang tersimpan di database saat ini.',
    string $actionLabel = '',
    string $actionUrl = '',
    string $badgeText = ''
): void {
?>
  <div class="med-card p-8 text-center flex flex-col items-center justify-center my-2">
    <?php if ($badgeText !== ''): ?>
      <span class="px-3 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-700 text-[11px] font-extrabold mb-3">
        <?= htmlspecialchars($badgeText) ?>
      </span>
    <?php endif; ?>

    <div class="w-16 h-16 rounded-2xl bg-teal-50 border border-teal-100 text-teal-600 flex items-center justify-center text-2xl mb-4">
      <i class="fa-solid <?= htmlspecialchars($icon) ?>"></i>
    </div>

    <h3 class="text-sm font-extrabold text-slate-900 mb-1">
      <?= htmlspecialchars($title) ?>
    </h3>

    <p class="text-xs text-slate-500 leading-relaxed max-w-xs mb-4">
      <?= htmlspecialchars($description) ?>
    </p>

    <?php if ($actionLabel !== '' && $actionUrl !== ''): ?>
      <a href="<?= htmlspecialchars($actionUrl) ?>"
         class="px-5 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-extrabold inline-flex items-center gap-2 no-underline transition shadow-2xs">
        <i class="fa-solid fa-plus text-[11px]"></i>
        <span><?= htmlspecialchars($actionLabel) ?></span>
      </a>
    <?php endif; ?>
  </div>
<?php
}
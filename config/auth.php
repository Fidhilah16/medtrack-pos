<?php
/**
 * HELPER AUTENTIKASI RINGAN (REMEMBER ME COOKIE 30 HARI)
 * Lokasi File: medtrack/config/auth.php
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/database.php';

/**
 * Mengambil data user yang sedang aktif dari Session atau Cookie Remember Me.
 * Jika belum ada yang dipilih, otomatis mengarahkan ke halaman pilih profil (index.php).
 */
function getActiveUser(PDO $pdo, bool $redirectIfEmpty = true): ?array
{
    $userId = $_SESSION['medtrack_user_id'] ?? $_COOKIE['medtrack_remember_user'] ?? null;

    if ($userId) {
        $stmt = $pdo->prepare("
            SELECT u.id, u.store_id, u.full_name, u.role_label, u.avatar_icon, s.store_name
            FROM store_users u
            JOIN stores s ON s.id = u.store_id
            WHERE u.id = ? AND u.is_active = 1
            LIMIT 1
        ");
        $stmt->execute([(int)$userId]);
        $user = $stmt->fetch();

        if ($user) {
            $_SESSION['medtrack_user_id'] = $user['id'];
            return $user;
        }
    }

    if ($redirectIfEmpty) {
        header('Location: index.php');
        exit;
    }

    return null;
}

/**
 * Menyimpan sesi & cookie Remember Me selama 30 hari
 */
function loginWithRememberMe(int $userId): void
{
    $_SESSION['medtrack_user_id'] = $userId;
    // Cookie berlaku 30 hari (86400 detik * 30)
    setcookie('medtrack_remember_user', (string)$userId, [
        'expires'  => time() + (86400 * 30),
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
}

/**
 * Menghapus sesi saat ingin ganti shift / ganti user
 */
function switchUserLogout(): void
{
    unset($_SESSION['medtrack_user_id']);
    setcookie('medtrack_remember_user', '', time() - 3600, '/');
}
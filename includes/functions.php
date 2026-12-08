<?php
declare(strict_types=1);

function e(mixed $value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function app_url(string $page = 'dashboard', array $params = []): string
{
    return BASE_URL . '/index.php?' . http_build_query(array_merge(['page' => $page], $params));
}

function redirect(string $page = 'dashboard', array $params = []): never
{
    header('Location: ' . app_url($page, $params));
    exit;
}

function tanggal_acuan(): string
{
    if (DEMO_MODE) return TANGGAL_ACUAN;
    static $currentDate = null;
    if ($currentDate === null) {
        $currentDate = (string)db()->query('SELECT CURDATE()')->fetchColumn();
    }
    return $currentDate;
}

function text_length(string $value): int
{
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

function format_tanggal(?string $date, bool $withYear = true): string
{
    if (!$date) return '-';
    $timestamp = strtotime($date);
    if ($timestamp === false) return e($date);
    return date($withYear ? 'd/m/Y' : 'd/m', $timestamp);
}

function format_rupiah(float|int|string|null $amount): string
{
    return 'Rp' . number_format((float)$amount, 0, ',', '.');
}

function format_bulan_id(string $date, bool $short = false): string
{
    $months = $short
        ? [1=>'Jan',2=>'Feb',3=>'Mar',4=>'Apr',5=>'Mei',6=>'Jun',7=>'Jul',8=>'Agu',9=>'Sep',10=>'Okt',11=>'Nov',12=>'Des']
        : [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];
    $timestamp = strtotime($date);
    if ($timestamp === false) return e($date);
    return $months[(int)date('n', $timestamp)] . ' ' . date('Y', $timestamp);
}

function bulan_valid(string $month): bool
{
    if (!preg_match('/^(\d{4})-(\d{2})$/', $month, $matches)) return false;
    return checkdate((int)$matches[2], 1, (int)$matches[1]);
}

function tahun_valid(string $year): bool
{
    return preg_match('/^\d{4}$/', $year) === 1 && (int)$year >= 1900 && (int)$year <= 2100;
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function take_flash(): ?array
{
    $message = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $message;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        http_response_code(419);
        exit('Permintaan tidak valid. Silakan muat ulang halaman.');
    }
}

function require_login(): void
{
    if (empty($_SESSION['user'])) {
        header('Location: ' . BASE_URL . '/login.php');
        exit;
    }
}

function require_role(array $roles): void
{
    require_login();
    $role = $_SESSION['user']['role'] ?? '';
    if (!in_array($role, $roles, true)) {
        http_response_code(403);
        echo '<div style="font-family:Arial;padding:40px"><h2>Akses ditolak</h2><p>Akun Anda tidak memiliki izin untuk membuka halaman ini.</p><a href="' . e(app_url()) . '">Kembali ke dashboard</a></div>';
        exit;
    }
}

function current_role_label(): string
{
    return ($_SESSION['user']['role'] ?? '') === 'kepala_klinik' ? 'Kepala Klinik' : 'Petugas';
}

function pagination_data(int $total, int $page, int $perPage = 10): array
{
    $pages = max(1, (int)ceil($total / $perPage));
    $page = min(max(1, $page), $pages);
    return ['page' => $page, 'pages' => $pages, 'offset' => ($page - 1) * $perPage, 'per_page' => $perPage];
}

function render_pagination(string $pageName, int $page, int $pages, array $params = []): void
{
    if ($pages <= 1) return;
    echo '<nav aria-label="Navigasi halaman"><ul class="pagination pagination-sm mb-0">';
    for ($i = 1; $i <= $pages; $i++) {
        $url = app_url($pageName, array_merge($params, ['halaman' => $i]));
        echo '<li class="page-item ' . ($i === $page ? 'active' : '') . '"><a class="page-link" href="' . e($url) . '">' . $i . '</a></li>';
    }
    echo '</ul></nav>';
}

function friendly_db_error(Throwable $error): string
{
    if ($error instanceof PDOException && (string)$error->getCode() === '23000') {
        return 'Data tidak dapat diproses karena masih memiliki relasi atau ID sudah digunakan. Periksa kembali data yang dipilih.';
    }
    return 'Terjadi kesalahan saat menyimpan data. Periksa kembali isian dan koneksi database.';
}

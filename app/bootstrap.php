<?php
declare(strict_types=1);

require_once __DIR__ . '/catalog.php';

function config(): array
{
    static $config;
    if ($config === null) {
        $root = dirname(__DIR__);
        $overrides = is_file($root . '/config.local.php') ? require $root . '/config.local.php' : [];
        $config = array_replace(require $root . '/config.example.php', $overrides);
        foreach ($config as $key => $value) {
            $environment = getenv('CCJNKR_' . strtoupper($key));
            if ($environment !== false) {
                $config[$key] = $environment;
            }
        }
    }
    return $config;
}

function db(): PDO
{
    static $connection;
    if ($connection === null) {
        $c = config();
        $connection = new PDO(
            "mysql:host={$c['db_host']};port={$c['db_port']};dbname={$c['db_name']};charset=utf8mb4",
            $c['db_user'], $c['db_password'],
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_EMULATE_PREPARES => false, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC],
        );
    }
    return $connection;
}

function e(string|int|null $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function site(string $path): string
{
    $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php')), '/');
    return $base . '/' . ltrim($path, '/');
}

function assetUrl(string $name): string
{
    static $urls = [];
    if (!isset($urls[$name])) {
        $path = 'assets/' . $name;
        $file = dirname(__DIR__) . '/public/' . $path;
        $hash = is_file($file) ? hash_file('sha256', $file) : false;
        $urls[$name] = site($path) . ($hash ? '?v=' . substr($hash, 0, 12) : '');
    }
    return $urls[$name];
}

function pageUrl(string $page = 'home', array $params = []): string
{
    return site('index.php') . ($page === 'home' ? '' : '?' . http_build_query(['page' => $page] + $params));
}

function adminUrl(string $view = 'dashboard', array $params = []): string
{
    return site('admin.php') . '?' . http_build_query(['view' => $view] + $params);
}

function textValue(array $source, string $name): string
{
    return is_string($source[$name] ?? null) ? trim($source[$name]) : '';
}

function length(string $value): int
{
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

function httpsUrl(string $value): bool
{
    return filter_var($value, FILTER_VALIDATE_URL) !== false && strtolower((string) parse_url($value, PHP_URL_SCHEME)) === 'https';
}

function imagePath(string $value): bool
{
    return preg_match('~^assets/[a-zA-Z0-9_-][a-zA-Z0-9_.-]*\.(?:webp|png|jpe?g)$~iD', $value) === 1;
}

function projectImage(string $value): string
{
    return imagePath($value) ? site($value) : (httpsUrl($value) ? $value : site('assets/web-development.webp'));
}

function startWeb(): void
{
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('X-Frame-Options: DENY');
    ini_set('session.use_strict_mode', '1');
    session_name('ccjnkr_session');
    session_set_cookie_params([
        'path' => site(''),
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function csrf(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function csrfValid(): bool
{
    return hash_equals(csrf(), textValue($_POST, 'csrf'));
}

function redirect(string $url): never
{
    header('Location: ' . $url, true, 303);
    exit;
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }
    $value = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $value;
}

function reportError(Throwable $error): void
{
    error_log('CCJNKR error: ' . get_class($error) . ' (' . $error->getCode() . ')');
}

function allowRequest(PDO $db, string $area, int $maxAttempts, int $seconds): bool
{
    $bucket = hash('sha256', $area . ':' . ($_SERVER['REMOTE_ADDR'] ?? 'local'));
    $db->prepare('DELETE FROM request_limits WHERE expires_at <= UNIX_TIMESTAMP()')->execute();
    $query = $db->prepare('INSERT INTO request_limits (bucket, attempts, expires_at) VALUES (?, 1, UNIX_TIMESTAMP() + ?) ON DUPLICATE KEY UPDATE attempts = attempts + 1');
    $query->execute([$bucket, $seconds]);
    $query = $db->prepare('SELECT attempts FROM request_limits WHERE bucket = ?');
    $query->execute([$bucket]);
    return (int) $query->fetchColumn() <= $maxAttempts;
}

function icon(string $name): void
{
    $paths = [
        'web' => '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M10 12l-2 2 2 2m4-4 2 2-2 2"/>',
        'support' => '<rect x="3" y="4" width="18" height="13" rx="2"/><path d="M8 21h8m-4-4v4m-4-10h2l1.5-2 2 4 1.5-2H17"/>',
        'arrow' => '<path d="M4 12h15m-6-6 6 6-6 6"/>',
        'external' => '<path d="M7 17 17 7M7 7h10v10"/>',
        'check' => '<path d="m5 12 4 4L19 6"/>',
        'menu' => '<path d="M4 6h16M4 12h16M4 18h16"/>',
        'dashboard' => '<rect x="4" y="4" width="7" height="7" rx="1"/><rect x="13" y="4" width="7" height="7" rx="1"/><rect x="4" y="13" width="7" height="7" rx="1"/><rect x="13" y="13" width="7" height="7" rx="1"/>',
        'inbox' => '<path d="M5 5h14l2 9v5H3v-5l2-9Z"/><path d="M3 14h6l1 2h4l1-2h6"/>',
        'sliders' => '<path d="M5 6h14M5 12h14M5 18h14M9 3v6m6 0v6m-5 0v6"/>',
        'logout' => '<path d="M10 4H5v16h5m4-4 4-4-4-4m4 4H9"/>',
        'download' => '<path d="M12 4v11m-5-5 5 5 5-5M4 15v5h16v-5"/>',
        'lock' => '<rect x="5" y="10" width="14" height="10" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3m-4 4v2"/>',
    ];
    if (isset($paths[$name])) {
        echo '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $paths[$name] . '</svg>';
    }
}

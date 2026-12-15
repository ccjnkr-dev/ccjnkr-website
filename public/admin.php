<?php
declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';
require dirname(__DIR__) . '/app/repository.php';
require dirname(__DIR__) . '/app/admin/actions.php';

startWeb();
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex, nofollow');
csrf();

$view = textValue($_GET, 'view') ?: 'dashboard';
$id = filter_var(textValue($_GET, 'id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 0;
$showSamples = textValue($_GET, 'kind') === 'sample';
$post = $_SERVER['REQUEST_METHOD'] === 'POST';
$admin = isset($_SESSION['admin_id']) && time() - ($_SESSION['admin_seen'] ?? 0) <= 1800;
if ($admin) {
    $_SESSION['admin_seen'] = time();
} else {
    unset($_SESSION['admin_id'], $_SESSION['admin_seen']);
    if ($view !== 'login') {
        redirect(adminUrl('login'));
    }
}

$error = null;
$projectErrors = [];
if ($post && !csrfValid()) {
    http_response_code(403);
    $error = 'Your session expired. Reload the page and try again.';
    $post = false;
}

try {
    if ($view === 'login' && $admin) redirect(adminUrl());
    if ($view === 'login' && $post) signIn();
    if ($admin && $view === 'logout' && $post) {
        $_SESSION = [];
        session_regenerate_id(true);
        redirect(adminUrl('login'));
    }

    if ($admin && $view !== 'login') {
        $db = db();
        switch ($view) {
            case 'dashboard':
                $stats = $db->query('SELECT status, COUNT(*) AS total FROM inquiries GROUP BY status')->fetchAll(PDO::FETCH_KEY_PAIR);
                $inquiries = $db->query('SELECT id, full_name, service, status, created_at FROM inquiries ORDER BY id DESC LIMIT 7')->fetchAll();
                break;
            case 'inquiries':
                $filter = textValue($_GET, 'status');
                $filter = in_array($filter, STATUSES, true) ? $filter : '';
                $number = max(1, min(1_000_000, (int) textValue($_GET, 'p')));
                $offset = ($number - 1) * 25;
                $where = $filter ? ' WHERE status = ?' : '';
                $query = $db->prepare('SELECT id, full_name, service, status, created_at FROM inquiries' . $where . ' ORDER BY id DESC LIMIT 26 OFFSET ' . $offset);
                $query->execute($filter ? [$filter] : []);
                $results = $query->fetchAll();
                $hasNext = count($results) > 25;
                $inquiries = array_slice($results, 0, 25);
                break;
            case 'inquiry':
                $inquiry = inquiryRow($id);
                if (!$inquiry) {
                    $view = 'missing';
                    break;
                }
                if ($post && textValue($_POST, 'action') === 'status') {
                    $status = textValue($_POST, 'status');
                    if (!in_array($status, STATUSES, true)) {
                        $error = 'Choose a valid inquiry status.';
                        http_response_code(422);
                        break;
                    }
                    $db->prepare('UPDATE inquiries SET status = ? WHERE id = ?')->execute([$status, $id]);
                    flash('success', 'Inquiry status updated.');
                    redirect(adminUrl('inquiry', ['id' => $id]));
                }
                if ($post && textValue($_POST, 'action') === 'notify') {
                    $state = notifyInquiry($db, $id);
                    flash($state === 'Sent' ? 'success' : 'error', $state === 'Sent' ? 'Email accepted by the mail transport.' : 'Email could not be sent. Check the mail configuration and try again.');
                    redirect(adminUrl('inquiry', ['id' => $id]));
                }
                break;
            case 'attachment':
                session_write_close();
                downloadAttachment($id);
            case 'projects':
                $query = $db->prepare('SELECT id, title, category, published, featured FROM projects WHERE is_sample = ? ORDER BY id DESC');
                $query->execute([(int) $showSamples]);
                $projects = $query->fetchAll();
                break;
            case 'project':
                $project = $id ? findProject($id, false) : ['is_sample' => (int) $showSamples];
                if ($id && !$project) {
                    $view = 'missing';
                    break;
                }
                if ($post && textValue($_POST, 'action') === 'delete' && $id) {
                    if (textValue($_POST, 'confirm_delete') !== 'yes') {
                        $error = 'Confirm deletion before continuing.';
                        break;
                    }
                    $db->prepare('DELETE FROM projects WHERE id = ?')->execute([$id]);
                    flash('success', 'Project deleted.');
                    redirect(adminUrl('projects', $project['is_sample'] ? ['kind' => 'sample'] : []));
                }
                if ($post && textValue($_POST, 'action') === 'save') {
                    [$project, $projectErrors] = saveProject($id);
                }
                break;
            case 'services':
                if ($post) {
                    $keys = array_keys(SERVICES);
                    $descriptions = array_map(static fn($key) => textValue($_POST, $key), $keys);
                    $valid = array_filter($descriptions, static fn($description) => $description !== '' && length($description) <= 2500);
                    if (count($valid) === count($keys)) {
                        $db->beginTransaction();
                        $query = $db->prepare('INSERT INTO services (slug, description) VALUES (?, ?) ON DUPLICATE KEY UPDATE description = VALUES(description)');
                        foreach ($keys as $index => $key) $query->execute([$key, $descriptions[$index]]);
                        $db->commit();
                        flash('success', 'Service descriptions updated.');
                        redirect(adminUrl('services'));
                    }
                    http_response_code(422);
                    $error = 'Enter a description of up to 2,500 characters for each service.';
                }
                $services = serviceCatalog();
                if (isset($descriptions)) {
                    foreach ($keys as $index => $key) $services[$key]['description'] = $descriptions[$index];
                }
                break;
            default:
                $view = 'missing';
        }
    }
} catch (Throwable $exception) {
    if (isset($db) && $db->inTransaction()) $db->rollBack();
    reportError($exception);
    http_response_code(503);
    $view = $admin ? 'unavailable' : 'login';
    $error = 'Administration is temporarily unavailable. Check the database setup and try again.';
}
if ($view === 'missing') http_response_code(404);

$titles = [
    'login' => 'Administrator Sign In', 'dashboard' => 'Overview', 'inquiries' => 'Inquiries',
    'inquiry' => 'Inquiry #' . $id, 'projects' => 'Portfolio',
    'project' => $id ? 'Edit Project' : 'Add Project', 'services' => 'Service Descriptions',
    'missing' => 'Page Not Found', 'unavailable' => 'Administration Unavailable',
];
$title = $titles[$view];
$success = flash('success');
$error ??= flash('error');

require dirname(__DIR__) . '/app/admin/header.php';
require dirname(__DIR__) . '/app/admin/' . $view . '.php';
require dirname(__DIR__) . '/app/admin/footer.php';

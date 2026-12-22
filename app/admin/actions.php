<?php
declare(strict_types=1);

function signIn(): void
{
    $email = strtolower(textValue($_POST, 'email'));
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $db = db();
    if (!allowRequest($db, 'login', 8, 900)) {
        flash('error', 'Too many sign-in attempts. Try again in 15 minutes.');
        redirect(adminUrl('login'));
    }
    $query = $db->prepare('SELECT id, password_hash FROM administrators WHERE email = ?');
    $query->execute([strlen($email) <= 254 ? $email : '']);
    $administrator = $query->fetch();
    $hash = $administrator['password_hash'] ?? '$2y$12$uGxb9wlXEkHVcKcbsRrN8Oo/5xJ54NYpWaINHR08muAzI56pHfrim';
    $valid = strlen($password) <= 72 && password_verify($password, $hash);
    if (!$administrator || !$valid) {
        flash('error', 'The email or password is incorrect.');
        redirect(adminUrl('login'));
    }

    $db->prepare('DELETE FROM request_limits WHERE bucket = ?')->execute([
        hash('sha256', 'login:' . ($_SERVER['REMOTE_ADDR'] ?? 'local')),
    ]);
    session_regenerate_id(true);
    $_SESSION = ['admin_id' => (int) $administrator['id'], 'admin_seen' => time()];
    redirect(adminUrl());
}

function inquiryRow(int $id): ?array
{
    $query = db()->prepare('SELECT id, full_name, email, phone, facebook_url, company, service, budget, requirements,
        attachment_name, status, notification, created_at FROM inquiries WHERE id = ?');
    $query->execute([$id]);
    return $query->fetch() ?: null;
}

function downloadAttachment(int $id): never
{
    $query = db()->prepare('SELECT attachment_name, attachment FROM inquiries WHERE id = ? AND attachment IS NOT NULL');
    $query->execute([$id]);
    $row = $query->fetch();
    if (!$row) {
        http_response_code(404);
        exit('Attachment not found.');
    }
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename*=UTF-8\'\'' . rawurlencode($row['attachment_name']));
    header('Content-Length: ' . strlen($row['attachment']));
    echo $row['attachment'];
    exit;
}

const PROJECT_FIELDS = [
    'title' => ['Project Title', 140],
    'description' => ['Short Description', 400],
    'details' => ['Project Details', 8000],
    'technologies' => ['Technologies Used', 255],
    'image_url' => ['Image Path or HTTPS URL', 500],
    'website' => ['Live Website URL', 500],
];

function saveProject(int $id): array
{
    $project = [];
    $errors = [];
    foreach (PROJECT_FIELDS as $key => [$label, $max]) {
        $project[$key] = textValue($_POST, $key);
        if ($key !== 'website' && $project[$key] === '') {
            $errors[] = $label . ' is required.';
        } elseif (length($project[$key]) > $max) {
            $errors[] = $label . ' must be ' . $max . ' characters or fewer.';
        }
    }
    $project['category'] = textValue($_POST, 'category');
    if (!isset(PROJECT_CATEGORIES[$project['category']])) {
        $errors[] = 'Choose a project category.';
    }
    $image = $project['image_url'];
    if ($image && !(httpsUrl($image) || (imagePath($image) && is_file(dirname(__DIR__, 2) . '/public/' . $image)))) {
        $errors[] = 'Enter an existing image in public/assets or a valid HTTPS image URL.';
    }
    if ($project['website'] && !httpsUrl($project['website'])) {
        $errors[] = 'The live website link must start with https://.';
    }
    $type = textValue($_POST, 'is_sample');
    if (!in_array($type, ['0', '1'], true)) {
        $errors[] = 'Choose whether this is completed work or a sample project.';
    }
    $project['is_sample'] = (int) $type;
    foreach (['featured', 'published'] as $flag) {
        $project[$flag] = isset($_POST[$flag]) ? 1 : 0;
    }
    if ($errors) {
        http_response_code(422);
        return [$project, $errors];
    }

    $db = db();
    $fields = array_keys($project);
    $values = array_values($project);
    if ($id) {
        $assignments = array_map(static fn($field) => $field . ' = ?', $fields);
        $db->prepare('UPDATE projects SET ' . implode(', ', $assignments) . ' WHERE id = ?')
            ->execute([...$values, $id]);
    } else {
        $placeholders = implode(', ', array_fill(0, count($fields), '?'));
        $db->prepare('INSERT INTO projects (' . implode(', ', $fields) . ') VALUES (' . $placeholders . ')')
            ->execute($values);
    }
    flash('success', $id ? 'Project updated.' : 'Project added.');
    redirect(adminUrl('projects', $project['is_sample'] ? ['kind' => 'sample'] : []));
}

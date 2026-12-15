<?php
declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

try {
    $c = config();
    if (!preg_match('/^[a-zA-Z0-9_]+$/D', $c['db_name'])) {
        throw new RuntimeException('Use letters, digits, and underscores for the database name.');
    }

    try {
        $db = db();
    } catch (PDOException $error) {
        if (($error->errorInfo[1] ?? null) !== 1049) {
            throw $error;
        }
        $server = new PDO("mysql:host={$c['db_host']};port={$c['db_port']};charset=utf8mb4", $c['db_user'], $c['db_password']);
        $server->exec('CREATE DATABASE IF NOT EXISTS `' . $c['db_name'] . '` CHARACTER SET utf8mb4');
        $db = db();
    }

    $schema = file_get_contents(dirname(__DIR__) . '/database/schema.sql');
    foreach (explode(';', $schema) as $sql) {
        if (trim($sql) !== '') {
            $db->exec($sql);
        }
    }

    $db->beginTransaction();
    $init = $db->exec("INSERT IGNORE INTO app_meta (name) VALUES ('initial-catalog')");
    if ($init === 1) {
        $service = $db->prepare('INSERT INTO services (slug, description) VALUES (?, ?)');
        foreach (SERVICES as $slug => $entry) {
            $service->execute([$slug, $entry['description']]);
        }
        $project = $db->prepare('INSERT INTO projects (title, category, description, details, technologies, image_url, featured, is_sample, published) VALUES (?, ?, ?, ?, ?, ?, ?, 1, 1)');
        foreach (SAMPLE_PROJECTS as $entry) {
            $project->execute(array_values($entry));
        }
    }
    $sampleInit = $db->exec("INSERT IGNORE INTO app_meta (name) VALUES ('additional-sample-concepts')");
    if ($sampleInit === 1) {
        $project = $db->prepare(
            'INSERT INTO projects (title, category, description, details, technologies, image_url, featured, is_sample, published)
             SELECT ?, ?, ?, ?, ?, ?, ?, 1, 1
             WHERE NOT EXISTS (SELECT 1 FROM projects WHERE title = ? AND is_sample = 1)'
        );
        foreach (ADDITIONAL_SAMPLE_PROJECTS as $entry) {
            $project->execute([...array_values($entry), $entry['title']]);
        }
    }
    $db->commit();
    echo "Database and catalog are ready.\n";

    $email = $argv[1] ?? '';
    if ($email === '') {
        echo "Run this script with your admin email to create or update an administrator.\n";
        exit;
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
        throw new RuntimeException('Provide a valid administrator email.');
    }
    $password = getenv('CCJNKR_ADMIN_PASSWORD');
    if ($password === false) {
        echo 'Administrator password (12 to 72 bytes, visible as you type): ';
        $password = rtrim((string) fgets(STDIN), "\r\n");
    }
    if (strlen($password) < 12 || strlen($password) > 72) {
        throw new RuntimeException('Use an administrator password between 12 and 72 bytes.');
    }
    $db->prepare('INSERT INTO administrators (email, password_hash) VALUES (?, ?) ON DUPLICATE KEY UPDATE password_hash = VALUES(password_hash)')
        ->execute([strtolower($email), password_hash($password, PASSWORD_DEFAULT)]);
    echo "Administrator access is ready.\n";
} catch (Throwable $error) {
    if (isset($db) && $db->inTransaction()) {
        $db->rollBack();
    }
    fwrite(STDERR, $error->getMessage() . "\n");
    exit(1);
}

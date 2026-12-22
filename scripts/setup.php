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
        $server = connectDatabase(null);
        $server->exec('CREATE DATABASE IF NOT EXISTS `' . $c['db_name'] . '` CHARACTER SET utf8mb4');
        $db = db();
    }

    $schema = file_get_contents(dirname(__DIR__) . '/database/schema.sql');
    foreach (explode(';', $schema) as $sql) {
        if (trim($sql) !== '') {
            $db->exec($sql);
        }
    }

    $columns = $db->query("SELECT COUNT(*) FROM information_schema.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'inquiries' AND COLUMN_NAME = 'facebook_url'");
    if (!(int) $columns->fetchColumn()) {
        try {
            $db->exec('ALTER TABLE inquiries ADD COLUMN facebook_url VARCHAR(500) NULL AFTER phone');
        } catch (PDOException $error) {
            if (($error->errorInfo[1] ?? null) !== 1060) throw $error;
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
    $copyRefresh = $db->exec("INSERT IGNORE INTO app_meta (name) VALUES ('plain-language-catalog')");
    if ($copyRefresh === 1) {
        // Update only the original seed copy, preserving changes made in administration.
        $oldServices = [
            'website-development' => 'Launch a website that explains what you do, helps customers reach you, and supports the way you work.',
            'it-support' => 'Get practical help with computer problems, component upgrades, and software setup for work or personal use.',
        ];
        $updateService = $db->prepare('UPDATE services SET description = ? WHERE slug = ? AND BINARY description = ?');
        foreach ($oldServices as $slug => $description) {
            $updateService->execute([SERVICES[$slug]['description'], $slug, $description]);
        }

        $oldProjects = [
            'Small Business Website' => [
                'description' => 'A concept for a small business site with service pages and customer inquiries.',
                'details' => 'This sample illustrates a responsive homepage, a service catalog, and a contact form that gives visitors a clear next step.',
            ],
            'Service Request Portal' => [
                'description' => 'A web application concept for submitting and tracking service requests.',
                'details' => 'This sample illustrates an inquiry workflow with customer-facing forms and an internal queue for managing requests.',
            ],
            'Inventory Management System' => [
                'description' => 'A system concept for tracking stock levels, item records, and changes.',
                'details' => 'This sample illustrates an internal dashboard that groups inventory records, tracks updates, and highlights items with low stock.',
            ],
            'Workstation Diagnostics and Upgrade' => [
                'description' => 'An example of how we diagnose computer problems and plan an upgrade.',
                'details' => 'This sample outlines a typical engagement, including component checks, evaluation of upgrade options, installation, and testing.',
            ],
            'Online Storefront' => [
                'description' => 'A sample shop with a product catalog, product pages, and a checkout flow for a small retailer.',
                'details' => 'This concept shows how customers could browse products, check availability, add items to their cart, and place an order. Stock tracking and order management can be tailored to the business.',
            ],
            'Appointment Scheduling Portal' => [
                'description' => 'A sample booking portal for a business that offers appointments.',
                'details' => 'This concept shows how a client business could publish service availability, accept booking requests, and manage appointments through a staff calendar.',
            ],
        ];
        $updateProject = $db->prepare('UPDATE projects SET
            description = CASE WHEN BINARY description = ? THEN ? ELSE description END,
            details = CASE WHEN BINARY details = ? THEN ? ELSE details END
            WHERE is_sample = 1 AND title = ? AND category = ?');
        foreach ([...SAMPLE_PROJECTS, ...ADDITIONAL_SAMPLE_PROJECTS] as $entry) {
            if (!isset($oldProjects[$entry['title']])) {
                continue;
            }
            $old = $oldProjects[$entry['title']];
            $updateProject->execute([
                $old['description'], $entry['description'], $old['details'], $entry['details'],
                $entry['title'], $entry['category'],
            ]);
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

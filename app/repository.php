<?php
declare(strict_types=1);

function serviceCatalog(): array
{
    $catalog = SERVICES;
    try {
        foreach (db()->query('SELECT slug, description FROM services') as $row) {
            if (isset($catalog[$row['slug']])) {
                $catalog[$row['slug']]['description'] = $row['description'];
            }
        }
    } catch (PDOException $error) {
        reportError($error);
    }
    return $catalog;
}

function publicProjects(): array
{
    try {
        return db()->query('SELECT * FROM projects WHERE published = 1 ORDER BY featured DESC, id ASC')->fetchAll();
    } catch (PDOException $error) {
        reportError($error);
        $samples = [...SAMPLE_PROJECTS, ...ADDITIONAL_SAMPLE_PROJECTS];
        return array_map(
            static fn(array $project, int $index): array => $project + ['id' => $index + 1, 'is_sample' => 1, 'website' => ''],
            $samples,
            array_keys($samples),
        );
    }
}

function findProject(int $id, bool $published = true): ?array
{
    $query = db()->prepare('SELECT * FROM projects WHERE id = ?' . ($published ? ' AND published = 1' : ''));
    $query->execute([$id]);
    return $query->fetch() ?: null;
}

function notifyInquiry(PDO $db, int $id): string
{
    $lock = hash('sha256', 'ccjnkr-notification:' . config()['db_name'] . ':' . $id);
    $query = $db->prepare('SELECT GET_LOCK(?, 0)');
    $query->execute([$lock]);
    if ((int) $query->fetchColumn() !== 1) {
        return 'In Progress';
    }

    try {
        $query = $db->prepare('SELECT notification FROM inquiries WHERE id = ?');
        $query->execute([$id]);
        $current = $query->fetchColumn();
        if (!$current || $current === 'Sent') {
            return $current ?: 'Unavailable';
        }

        $to = config()['notification_to'];
        $from = config()['notification_from'];
        $state = 'Unconfigured';
        if (filter_var($to, FILTER_VALIDATE_EMAIL) && filter_var($from, FILTER_VALIDATE_EMAIL)) {
            try {
                $sent = @mail(
                    $to,
                    'New CCJNKR inquiry #' . $id,
                    "A new inquiry has been saved. Sign in to the CCJNKR administration dashboard to review inquiry #" . $id . ".",
                    ['From' => $from, 'Content-Type' => 'text/plain; charset=UTF-8'],
                );
                $state = $sent ? 'Sent' : 'Failed';
            } catch (Throwable $error) {
                reportError($error);
                $state = 'Failed';
            }
        }
        $db->prepare('UPDATE inquiries SET notification = ? WHERE id = ?')->execute([$state, $id]);
        return $state;
    } finally {
        $db->prepare('SELECT RELEASE_LOCK(?)')->execute([$lock]);
    }
}

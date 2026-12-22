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

        $c = config();
        $to = $c['notification_to'];
        $from = $c['notification_from'];
        $transport = $c['notification_transport'];
        $state = 'Unconfigured';
        if (filter_var($to, FILTER_VALIDATE_EMAIL) && filter_var($from, FILTER_VALIDATE_EMAIL)) {
            $subject = 'New CCJNKR inquiry #' . $id;
            $body = "A new inquiry has been saved. Sign in to the CCJNKR administration dashboard to review inquiry #" . $id . ".";
            try {
                if ($transport === 'mail') {
                    $sent = @mail($to, $subject, $body, ['From' => $from, 'Content-Type' => 'text/plain; charset=UTF-8']);
                    $state = $sent ? 'Sent' : 'Failed';
                } elseif ($transport === 'resend' && $c['resend_api_key'] !== '') {
                    $key = hash('sha256', $c['db_host'] . ':' . $c['db_name'] . ':' . $id . ':' . $from . ':' . $to);
                    $request = curl_init('https://api.resend.com/emails');
                    curl_setopt_array($request, [
                        CURLOPT_POST => true,
                        CURLOPT_POSTFIELDS => json_encode(['from' => $from, 'to' => [$to], 'subject' => $subject, 'text' => $body], JSON_THROW_ON_ERROR),
                        CURLOPT_HTTPHEADER => [
                            'Authorization: Bearer ' . $c['resend_api_key'],
                            'Content-Type: application/json',
                            'Idempotency-Key: ccjnkr-' . $key,
                        ],
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_CONNECTTIMEOUT => 5,
                        CURLOPT_TIMEOUT => 10,
                    ]);
                    $response = curl_exec($request);
                    $status = curl_getinfo($request, CURLINFO_HTTP_CODE);
                    $state = $response !== false && $status >= 200 && $status < 300 ? 'Sent' : 'Failed';
                }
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

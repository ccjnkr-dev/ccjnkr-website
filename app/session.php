<?php
declare(strict_types=1);

// Store sessions in MySQL so requests on different container instances share them.
final class DatabaseSessionHandler implements SessionHandlerInterface, SessionIdInterface, SessionUpdateTimestampHandlerInterface
{
    private ?string $heldLock = null;

    public function __construct(private PDO $db, private int $lifetime) {}

    public function open(string $path, string $name): bool
    {
        return true;
    }

    public function create_sid(): string
    {
        return bin2hex(random_bytes(32));
    }

    private function lock(string $id): void
    {
        $lock = hash('sha256', 'ccjnkr-session:' . config()['db_name'] . ':' . $id);
        if ($lock === $this->heldLock) return;
        $this->close();
        $query = $this->db->prepare('SELECT GET_LOCK(?, 10)');
        $query->execute([$lock]);
        if ((int) $query->fetchColumn() !== 1) throw new RuntimeException('Session is busy.');
        $this->heldLock = $lock;
    }

    public function close(): bool
    {
        if ($this->heldLock !== null) {
            $query = $this->db->prepare('SELECT RELEASE_LOCK(?)');
            $query->execute([$this->heldLock]);
            $this->heldLock = null;
        }
        return true;
    }

    public function validateId(string $id): bool
    {
        $this->lock($id);
        $query = $this->db->prepare('SELECT 1 FROM web_sessions WHERE id = ? AND expires_at > UNIX_TIMESTAMP()');
        $query->execute([$id]);
        $valid = (bool) $query->fetchColumn();
        if (!$valid) $this->close();
        return $valid;
    }

    public function read(string $id): string|false
    {
        $this->lock($id);
        $query = $this->db->prepare('SELECT data FROM web_sessions WHERE id = ? AND expires_at > UNIX_TIMESTAMP()');
        $query->execute([$id]);
        $data = $query->fetchColumn();
        return $data === false ? '' : (string) $data;
    }

    public function write(string $id, string $data): bool
    {
        $this->lock($id);
        $query = $this->db->prepare('INSERT INTO web_sessions (id, data, expires_at)
            VALUES (?, ?, UNIX_TIMESTAMP() + ?) ON DUPLICATE KEY UPDATE data = VALUES(data), expires_at = VALUES(expires_at)');
        return $query->execute([$id, $data, $this->lifetime]);
    }

    public function updateTimestamp(string $id, string $data): bool
    {
        return $this->write($id, $data);
    }

    public function destroy(string $id): bool
    {
        $this->lock($id);
        return $this->db->prepare('DELETE FROM web_sessions WHERE id = ?')->execute([$id]);
    }

    public function gc(int $max_lifetime): int|false
    {
        return $this->db->exec('DELETE FROM web_sessions WHERE expires_at <= UNIX_TIMESTAMP()');
    }
}

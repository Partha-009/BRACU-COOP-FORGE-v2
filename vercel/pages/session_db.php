<?php
// Stores PHP sessions in the `sessions` table instead of in files.
// Needed on Vercel, where files written by one request are gone by the next one.

class DbSessionHandler implements SessionHandlerInterface
{
    private $conn;

    public function __construct($conn) { $this->conn = $conn; }

    public function open(string $path, string $name): bool { return true; }

    public function close(): bool { return true; }

    public function read(string $id): string|false
    {
        $stmt = mysqli_prepare($this->conn, "SELECT data FROM sessions WHERE session_id = ?");
        mysqli_stmt_bind_param($stmt, "s", $id);
        mysqli_stmt_execute($stmt);
        $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        return $row ? $row['data'] : "";
    }

    public function write(string $id, string $data): bool
    {
        $now = time();
        $stmt = mysqli_prepare($this->conn, "REPLACE INTO sessions (session_id, data, last_access) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssi", $id, $data, $now);
        return mysqli_stmt_execute($stmt);
    }

    public function destroy(string $id): bool
    {
        $stmt = mysqli_prepare($this->conn, "DELETE FROM sessions WHERE session_id = ?");
        mysqli_stmt_bind_param($stmt, "s", $id);
        return mysqli_stmt_execute($stmt);
    }

    public function gc(int $max_lifetime): int|false
    {
        $old = time() - $max_lifetime;
        $stmt = mysqli_prepare($this->conn, "DELETE FROM sessions WHERE last_access < ?");
        mysqli_stmt_bind_param($stmt, "i", $old);
        mysqli_stmt_execute($stmt);
        return mysqli_stmt_affected_rows($stmt);
    }
}

session_set_save_handler(new DbSessionHandler($conn), true);
session_start();
?>

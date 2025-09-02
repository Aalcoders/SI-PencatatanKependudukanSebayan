<?php
include_once __DIR__ . '/../controller/db.php'; // Sesuaikan path jika perlu

class User {
    private $connection;

    public function __construct($db) {
        $this->connection = $db->connection;
    }

    public function login(string $username, string $password): ?array {
        $stmt = $this->connection->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                return $user; //berhasil login
            }
        }
        return null; // Kembali null jika login gagal
    }
    
    // public function getByUsername(string $username): ?array {
    //     $stmt = $this->connection->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
    //     $stmt->bind_param("s", $username);
    //     $stmt->execute();
    //     $result = $stmt->get_result();
    //     if ($result && $result->num_rows > 0) {
    //         return $result->fetch_assoc();
    //     }
    //     return null;
    // }
    public function getByUsername(string $username): ?array {
    $stmt = $this->connection->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->num_rows > 0 ? $result->fetch_assoc() : null;
}


    public function getAll(): array {
        $result = $this->connection->query("SELECT * FROM users ORDER BY id DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }


    public function register(string $username, string $password, string $role = 'staf'): bool {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->connection->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        if (!$stmt) {
            // Bisa tambahkan logging error
            return false;
        }
        $stmt->bind_param("sss", $username, $passwordHash, $role);
        return $stmt->execute();
    }
}
?>

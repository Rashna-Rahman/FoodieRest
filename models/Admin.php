<?php
// Model: admin accounts (table: users, role = 'admin')
class Admin {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // true if this email is already in the users table
    public function emailExists($email) {
        $stmt = $this->conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->num_rows > 0;
    }

    // save a new admin (password is saved as a hash, never as plain text)
    public function register($fullName, $email, $phone, $gender, $password) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $role = "admin";

        $stmt = $this->conn->prepare(
            "INSERT INTO users (full_name, email, phone, gender, password, role) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $fullName, $email, $phone, $gender, $hash, $role);
        $stmt->execute();
    }

    // returns the admin row if email and password are right, otherwise null
    public function login($email, $password) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email = ? AND role = 'admin'");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $admin = $stmt->get_result()->fetch_assoc();

        if ($admin && password_verify($password, $admin["password"])) {
            return $admin;
        }
        return null;
    }
}
?>

<?php
require_once 'app/config/database.php';

class UserModel {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function findByEmail($email) {
        $stmt = $this->db->prepare('SELECT * FROM account WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function createUser($name, $email, $passwordHash) {
        $stmt = $this->db->prepare('INSERT INTO account (name, email, password) VALUES (:name, :email, :password)');
        return $stmt->execute([
            'name' => $name,
            'email' => $email,
            'password' => $passwordHash,
        ]);
    }
}
?>

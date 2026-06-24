<?php


class User {
    protected $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Méthode static : on utilise uniquement $pdo passé en paramètre
    public static function login($pdo, $email, $password) {
        try {
            // Hna khdemna b $pdo (paramètre) direct, machi $this->pdo !
            $stmt = $pdo->prepare("SELECT * FROM user WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password'])) {
                return $user; 
            }
            return false;
        } catch (PDOException $e) {
            return false;
        }
    }

    public static function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_unset();
        session_destroy();
    }
}
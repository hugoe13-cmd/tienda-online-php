<?php
namespace services;

use models\User;
use PDO;

require_once __DIR__ . '/../models/User.php';

class UsersService
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function findByUsername($username)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM usuarios WHERE username = :username AND is_deleted = false");
        $stmt->execute(['username' => $username]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) return null;

        // Obtener roles
        $stmt2 = $this->pdo->prepare("SELECT roles FROM user_roles WHERE user_id = :id");
        $stmt2->execute(['id' => $row['id']]);
        $roles = array_column($stmt2->fetchAll(PDO::FETCH_ASSOC), 'roles');

        return new User(
            $row['id'],
            $row['username'],
            $row['password'],
            $row['nombre'],
            $row['apellidos'],
            $row['email'],
            $roles
        );
    }

    public function createAdminIfNotExists()
    {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM usuarios WHERE username = 'admin'");
        if ($stmt->fetchColumn() == 0) {
            $hash = password_hash('admin123', PASSWORD_BCRYPT);
            $stmt = $this->pdo->prepare(
                "INSERT INTO usuarios (username, password, nombre, apellidos, email)
                 VALUES ('admin', :password, 'Administrador', 'Principal', 'admin@tienda.com')"
            );
            $stmt->execute(['password' => $hash]);

            $userId = $this->pdo->lastInsertId();
            $stmt = $this->pdo->prepare("INSERT INTO user_roles (user_id, roles) VALUES (:user_id, 'ROLE_ADMIN')");
            $stmt->execute(['user_id' => $userId]);
        }
    }

    public function createDefaultUserIfNotExists()
    {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM usuarios WHERE username = 'usuario'");
        if ($stmt->fetchColumn() == 0) {

            $hash = password_hash('usuario123', PASSWORD_BCRYPT);

            $stmt = $this->pdo->prepare(
                "INSERT INTO usuarios (username, password, nombre, apellidos, email)
                VALUES ('usuario', :password, 'Usuario', 'Normal', 'usuario@tienda.com')"
            );
            $stmt->execute(['password' => $hash]);

            $userId = $this->pdo->lastInsertId();

            // Insertar rol normal
            $stmt = $this->pdo->prepare(
                "INSERT INTO user_roles (user_id, roles) VALUES (:user_id, 'ROLE_USER')"
            );
            $stmt->execute(['user_id' => $userId]);
        }
    }

}

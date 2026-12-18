<?php
declare(strict_types=1);

class UserAccounts {
    /** Initialize the account repository. */
    public function __construct(private PDO $db) {}
    /** Insert a user with a hashed password and an existing role. */
    public function register(string $username,string $email,string $password,string $role): bool {
        $q=$this->db->prepare('INSERT INTO users (username,email,password_hash,role_id) SELECT ?,?,?,role_id FROM roles WHERE role_name=?');
        $q->execute([$username,$email,password_hash($password,PASSWORD_DEFAULT),$role]);
        return $q->rowCount()===1;
    }
    /** Return account data only if the password matches. */
    public function authenticate(string $email,string $password): ?array {
        $q=$this->db->prepare('SELECT u.*,r.role_name FROM users u JOIN roles r ON r.role_id=u.role_id WHERE u.email=?');
        $q->execute([$email]); $user=$q->fetch();
        return $user && password_verify($password,$user['password_hash']) ? $user : null;
    }
}

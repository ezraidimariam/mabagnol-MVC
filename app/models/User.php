<?php
namespace Models;
class User
{
    private int $id = 0;
    private string $username = '';
    private string $password = '';

    private \PDO $pdo;

    public function __construct(\PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function setUsername(string $username)
    {
        $this->username = $username;
    }

    public function setPassword(string $password)
    {
        $this->password = $password;
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    public function login(): bool
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM users WHERE username = ? AND password = ?"
        );
        $stmt->execute([$this->username, $this->password]);
        $data = $stmt->fetch(\PDO::FETCH_ASSOC);

        if ($data) {
            $this->id = (int)$data['id'];
            $this->username = $data['username'];
            return true;
        }

        return false;
    }

    public function logout()
    {
        session_start();
        session_destroy();
    }
}

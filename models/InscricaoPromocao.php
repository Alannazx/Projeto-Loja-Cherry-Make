<?php

require_once __DIR__ . '/../config/db.php';

class InscricaoPromocao
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function emailExiste(string $email): bool
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM inscricoes_promocoes WHERE email = :email");
        $stmt->execute([':email' => $email]);

        return (int) $stmt->fetchColumn() > 0;
    }

    public function cadastrar(string $nome, string $email): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO inscricoes_promocoes (nome, email, aceita_emails, data_cadastro)
             VALUES (:nome, :email, 1, NOW())"
        );

        return $stmt->execute([
            ':nome'  => $nome,
            ':email' => $email
        ]);
    }
}

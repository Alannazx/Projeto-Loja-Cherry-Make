<?php

require_once __DIR__ . '/../models/ClienteSite.php';

class ClienteSite
{
  
    public const VALIDAR_CPF = false;

    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public static function somenteDigitos(string $valor): string
    {
        return preg_replace('/\D+/', '', $valor) ?? '';
    }

    public static function validarCpf(string $cpf): bool
    {
        if (strlen($cpf) !== 11 || !ctype_digit($cpf)) {
            return false;
        }

        if (!self::VALIDAR_CPF) {
            return true;
        }

        if (preg_match('/^(\d)\1{10}$/', $cpf)) {
            return false;
        }
        for ($t = 9; $t < 11; $t++) {
            $soma = 0;
            for ($i = 0; $i < $t; $i++) {
                $soma += (int) $cpf[$i] * (($t + 1) - $i);
            }
            $digito = ((10 * $soma) % 11) % 10;
            if ((int) $cpf[$t] !== $digito) {
                return false;
            }
        }
        return true;
    }

    public function buscarPorCpf(string $cpf): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM cliente_site WHERE cpf = :cpf LIMIT 1");
        $stmt->execute([':cpf' => $cpf]);
        return $stmt->fetch() ?: null;
    }

    public function emailEmUso(string $email, ?string $cpfAtual = null): bool
    {
        $stmt = $this->db->prepare("SELECT cpf FROM cliente_site WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        $cpf = $stmt->fetchColumn();
        return $cpf !== false && $cpf !== $cpfAtual;
    }

    public function criar(array $d): void
    {
        $stmt = $this->db->prepare(
            "INSERT INTO cliente_site (cpf, nome, email, senha_hash, endereco, telefone)
             VALUES (:cpf, :nome, :email, :senha_hash, :endereco, :telefone)"
        );
        $stmt->execute([
            ':cpf'        => $d['cpf'],
            ':nome'       => $d['nome'],
            ':email'      => $d['email'],
            ':senha_hash' => password_hash($d['senha'], PASSWORD_DEFAULT),
            ':endereco'   => $d['endereco'],
            ':telefone'   => ($d['telefone'] ?? '') !== '' ? $d['telefone'] : null,
        ]);
    }

    public function autenticar(string $email, string $senha): ?array
    {
        $cliente = $this->buscarPorEmail($email);

        static $hashFicticio = null;
        $hashFicticio ??= password_hash(bin2hex(random_bytes(8)), PASSWORD_DEFAULT);
        $ok = password_verify($senha, $cliente['senha_hash'] ?? $hashFicticio);

        if (!$cliente || !$ok) {
            return null;
        }
        if (password_needs_rehash($cliente['senha_hash'], PASSWORD_DEFAULT)) {
            $stmt = $this->db->prepare("UPDATE cliente_site SET senha_hash = :h WHERE cpf = :cpf");
            $stmt->execute([':h' => password_hash($senha, PASSWORD_DEFAULT), ':cpf' => $cliente['cpf']]);
        }
        unset($cliente['senha_hash']);
        return $cliente;
    }

    private function buscarPorEmail(string $email): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM cliente_site WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        return $stmt->fetch() ?: null;
    }
}

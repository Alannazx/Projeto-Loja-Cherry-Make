<?php

require_once __DIR__ . '/../models/InscricaoPromocao.php';

class PromocaoController
{
    public function inscrever(): void
    {
        header('Content-Type: application/json; charset=utf-8');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->responder(405, false, 'Método não permitido.');
        }

        $nome = trim((string) ($_POST['nome'] ?? ''));
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));

        if ($nome === '' || mb_strlen($nome) > 100) {
            $this->responder(400, false, 'Informe um nome válido.');
        }

        if (strlen($email) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->responder(400, false, 'Informe um e-mail válido.');
        }

        try {
            $inscricao = new InscricaoPromocao();

            if (!$inscricao->emailExiste($email) && !$inscricao->cadastrar($nome, $email)) {
                $this->responder(500, false, 'Não foi possível concluir o cadastro.');
            }
        } catch (Throwable $e) {
            error_log('Promoção: ' . $e->getMessage());
            $this->responder(500, false, 'Não foi possível concluir o cadastro.');
        }

        $this->responder(200, true, '♥ Cadastro realizado com sucesso!');
    }

    private function responder(int $status, bool $sucesso, string $mensagem): void
    {
        http_response_code($status);

        echo json_encode([
            'sucesso'  => $sucesso,
            'mensagem' => $mensagem
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }
}

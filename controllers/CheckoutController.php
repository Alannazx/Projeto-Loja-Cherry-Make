<?php
require_once __DIR__ . '/../models/ClienteSite.php';

class CheckoutController
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function index(): void
    {
        $cliente = null;
        $cepCadastrado = '';

        if (!empty($_SESSION['cliente_site_cpf'])) {
            $cliente = (new ClienteSite())->buscarPorCpf((string) $_SESSION['cliente_site_cpf']);

            if ($cliente) {
                unset($cliente['senha_hash']);
                // O endereço cadastrado termina em "- CEP 00000-000" (ver ClienteController).
                if (preg_match('/CEP\s+(\d{5})-?(\d{3})\s*$/i', (string) $cliente['endereco'], $m)) {
                    $cepCadastrado = $m[1] . '-' . $m[2];
                }
            } else {
                // cadastro removido com a sessão aberta
                unset($_SESSION['cliente_site_cpf'], $_SESSION['cliente_site_nome']);
            }
        }

        if (!$cliente) {
            // depois de entrar, o cliente volta para cá
            $_SESSION['redirect_apos_login'] = 'index.php?controller=checkout&action=index';
        }

        require __DIR__ . '/../views/pagamento.php';
    }


    public function frete(): void
    {
        header(
            'Content-Type: application/json; charset=utf-8'
        );

        $cep =
            $_POST['cep'] ?? '';

        $valor =
            (float)(
                $_POST['valor'] ?? 0
            );

        $produtos = [];

        if (!empty($_POST['produtos'])) {

            $produtosRecebidos =
                json_decode(
                    $_POST['produtos'],
                    true
                );

            if (is_array($produtosRecebidos)) {

                $produtos =
                    $produtosRecebidos;

            }
        }

        $model =
            new Checkout($this->db);

        $resultado =
            $model->calcularFrete([

                'cep' => $cep,

                'valor' => $valor,

                'produtos' => $produtos

            ]);

        echo json_encode(
            $resultado,
            JSON_UNESCAPED_UNICODE
        );

        exit;
    }


    public function finalizar(): void
    {
        $_SESSION['compra_finalizada'] = true;

        header(
            'Location: index.php?controller=checkout&action=index&sucesso=1'
        );

        exit;
    }
}

<?php
require_once __DIR__ . '/../models/Venda.php';

class VendaController
{
    public function index(): void
    {
        $this->verificarLogin();

        $vendaModel = new Venda();

        $produtos   = $vendaModel->listarProdutos();
        $vendedores = $vendaModel->listarVendedores();
        $variacoes  = $vendaModel->listarVariacoesComEstoque();
        $vendas     = $vendaModel->listarRecentes();
        $flash      = $this->pegarFlash();

        require_once __DIR__ . '/../views/vendas.php';
    }

    public function salvar(): void
    {
        $this->verificarLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirecionarCaixa();
        }

        $cpf         = preg_replace('/\D+/', '', (string) ($_POST['cliente_cpf'] ?? ''));
        $nomeCliente = trim((string) ($_POST['cliente_nome'] ?? ''));
        $vendedorId  = (int) ($_POST['vendedor_id'] ?? 0);
        $variacaoIds = is_array($_POST['variacao_id'] ?? null) ? $_POST['variacao_id'] : [];
        $quantidades = is_array($_POST['quantidade'] ?? null) ? $_POST['quantidade'] : [];

        if (strlen($cpf) !== 11 || $nomeCliente === '') {
            $this->mensagem('error', 'Informe o CPF com 11 dígitos e o nome do cliente.');
            $this->redirecionarCaixa();
        }

        $vendaModel = new Venda();

        if (!in_array($vendedorId, array_map('intval', array_column($vendaModel->listarVendedores(), 'id')), true)) {
            $this->mensagem('error', 'Selecione o vendedor.');
            $this->redirecionarCaixa();
        }

        $itens = [];
        foreach ($variacaoIds as $i => $variacaoId) {
            $itens[] = [
                'variacao_id' => (int) $variacaoId,
                'quantidade'  => (int) ($quantidades[$i] ?? 0),
            ];
        }

        try {
            $cliente = $vendaModel->buscarClientePorCpf($cpf);
            $vendaId = $vendaModel->registrar(
                $vendedorId,
                (int) ($cliente['id'] ?? 0),
                $itens,
                ['nome' => $nomeCliente, 'cpf' => $cpf]
            );
            $this->mensagem('success', "Venda #{$vendaId} finalizada com sucesso no caixa!");
        } catch (InvalidArgumentException | RuntimeException $e) {
            $this->mensagem('error', 'Não foi possível concluir a venda: ' . $e->getMessage());
        } catch (Throwable $e) {
            error_log('Erro ao registrar venda: ' . $e->getMessage());
            $this->mensagem('error', 'Erro no caixa ao registrar a venda. Tente novamente.');
        }

        $this->redirecionarCaixa();
    }

    public function emitirNota(): void
    {
        $this->verificarLogin();
        require_once __DIR__ . '/NotafiscalController.php';
        (new NotafiscalController())->emitir('venda');
    }

    public function verNota(): void
    {
        $this->verificarLogin();
        require_once __DIR__ . '/NotafiscalController.php';
        (new NotafiscalController())->ver('venda');
    }

    public function buscarClientePorCpf(): void
    {
        $this->verificarLogin();
        header('Content-Type: application/json; charset=utf-8');

        $cpf = preg_replace('/\D+/', '', (string) ($_GET['cpf'] ?? ''));
        if (strlen($cpf) !== 11) {
            echo json_encode(['encontrado' => false, 'mensagem' => 'Informe um CPF com 11 dígitos.']);
            exit;
        }

        $cliente = (new Venda())->buscarClientePorCpf($cpf);
        if (!$cliente) {
            echo json_encode(['encontrado' => false, 'mensagem' => 'CPF não cadastrado. Digite o nome e o cliente será cadastrado ao finalizar a venda.']);
            exit;
        }

        echo json_encode([
            'encontrado' => true,
            'id'         => (int) $cliente['id'],
            'nome'       => $cliente['nome'],
        ]);
        exit;
    }

    private function verificarLogin(): void
    {
        if (!isset($_SESSION['usuario_id'])) {
            header('Location: index.php?controller=auth&action=form');
            exit;
        }
    }

    private function mensagem(string $tipo, string $texto): void
    {
        $_SESSION['flash'] = ['tipo' => $tipo, 'texto' => $texto];
    }

    private function pegarFlash(): ?array
    {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return is_array($flash) ? $flash : null;
    }

    private function redirecionarCaixa(): void
    {
        header('Location: index.php?controller=venda&action=index');
        exit;
    }
}

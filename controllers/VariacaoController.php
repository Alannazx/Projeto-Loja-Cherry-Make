<?php
require_once __DIR__ . '/../models/Variacao.php';
require_once __DIR__ . '/../models/Produto.php';

class VariacaoController
{
    public function index(): void
    {
        $this->check();

        $produtoId = (int) ($_GET['produto_id'] ?? 0);

        $variacaoModel = new Variacao();
        $produtos   = $variacaoModel->listarProdutos();
        $produto    = null;
        $variacoes  = [];
        $editar     = null;
        $flash      = $this->pegarFlash();

        if ($produtoId > 0) {
            $produto = (new Produto())->buscarPorId($produtoId);

            if (!$produto) {
                $this->mensagem('error', 'Produto não encontrado.');
                $this->redirecionar(0);
            }

            $variacoes = $variacaoModel->listarPorProduto($produtoId);

            if (isset($_GET['id'])) {
                $editar = $variacaoModel->buscarPorId((int) $_GET['id']);
                if ($editar && (int) $editar['produto_id'] !== $produtoId) {
                    $editar = null;
                }
            }
        }

        require_once __DIR__ . '/../views/variacoes.php';
    }
    public function salvar(): void
    {
        $this->check();
        $this->onlyAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirecionar(0);
        }

        $id        = (int) ($_POST['id'] ?? 0);
        $produtoId = (int) ($_POST['produto_id'] ?? 0);

        $tamanho = trim((string) ($_POST['tamanho'] ?? ''));
        $tamanho = $tamanho === '' ? null : $tamanho;

        $cor = trim((string) ($_POST['cor'] ?? ''));
        $cor = $cor === '' ? null : $cor;

        $sku = trim((string) ($_POST['sku'] ?? ''));

        $preco   = $this->lerPreco((string) ($_POST['preco'] ?? '0'));
        $estoque = max(0, (int) ($_POST['estoque'] ?? 0));

        $voltar = fn() => $this->redirecionar($produtoId, $id);

        if ($produtoId <= 0 || !(new Produto())->buscarPorId($produtoId)) {
            $this->mensagem('error', 'Produto não encontrado.');
            $this->redirecionar(0);
        }
        if ($sku === '' || strlen($sku) > 50) {
            $this->mensagem('error', 'Informe o SKU (até 50 caracteres).');
            $voltar();
        }
        if ($preco <= 0) {
            $this->mensagem('error', 'Informe um preço válido, maior que zero.');
            $voltar();
        }
        if ($tamanho !== null && mb_strlen($tamanho) > 10) {
            $this->mensagem('error', 'O tamanho deve ter no máximo 10 caracteres.');
            $voltar();
        }
        if ($cor !== null && mb_strlen($cor) > 30) {
            $this->mensagem('error', 'A cor/tom deve ter no máximo 30 caracteres.');
            $voltar();
        }

        $variacaoModel = new Variacao();

        $minimo = 0; 
        if ($id > 0) {
            $atual = $variacaoModel->buscarPorId($id);
            if (!$atual || (int) $atual['produto_id'] !== $produtoId) {
                $this->mensagem('error', 'Variação não encontrada.');
                $this->redirecionar($produtoId);
            }
            $minimo = (int) $atual['estoque_minimo'];
        }

        try {
            if ($id > 0) {
                $variacaoModel->atualizar($id, $tamanho, $cor, $sku, $preco);
            } else {
                $id = $variacaoModel->inserir($produtoId, $tamanho, $cor, $sku, $preco);
            }

            $variacaoModel->salvarEstoque($id, $estoque, $minimo);
            $variacaoModel->atualizarEstoqueDoProduto($produtoId);
        } catch (\PDOException $e) {
            error_log('Erro ao salvar variação: ' . $e->getMessage());
            $this->mensagem('error', 'Não foi possível salvar. Verifique se o SKU já existe em outra variação.');
            $this->redirecionar($produtoId, (int) ($_POST['id'] ?? 0));
        }

        if (!empty($_POST['remover_imagem'])) {
            Variacao::removerImagem($id);
        }
        $erroImagem = Variacao::salvarImagem($id, $_FILES['imagem'] ?? null);

        if ($erroImagem !== null) {
            $this->mensagem('error', 'Variação salva, mas a imagem não foi enviada: ' . $erroImagem);
        } else {
            $this->mensagem('success', 'Variação salva com sucesso!');
        }

        $this->redirecionar($produtoId);
    }

    public function deletar(): void
    {
        $this->check();
        $this->onlyAdmin();

        $id        = (int) ($_GET['id'] ?? 0);
        $produtoId = (int) ($_GET['produto_id'] ?? 0);

        if ($id <= 0 || $produtoId <= 0) {
            $this->mensagem('error', 'Parâmetros inválidos.');
            $this->redirecionar(0);
        }

        $variacaoModel = new Variacao();
        $variacao = $variacaoModel->buscarPorId($id);

        if (!$variacao || (int) $variacao['produto_id'] !== $produtoId) {
            $this->mensagem('error', 'Variação não encontrada.');
            $this->redirecionar($produtoId);
        }

        if ($variacaoModel->contarPorProduto($produtoId) <= 1) {
            $this->mensagem('error', 'O produto precisa ter pelo menos uma variação. Edite esta em vez de excluir.');
            $this->redirecionar($produtoId);
        }

        try {
            $variacaoModel->deletar($id);
            Variacao::removerImagem($id);
            $variacaoModel->atualizarEstoqueDoProduto($produtoId);
            $this->mensagem('success', 'Variação excluída.');
        } catch (\PDOException $e) {
            error_log('Erro ao excluir variação: ' . $e->getMessage());
            $this->mensagem(
                'error',
                'Esta variação já tem vendas ou movimentação de estoque e não pode ser excluída. '
                . 'Zere o estoque dela para que não seja mais vendida.'
            );
        }

        $this->redirecionar($produtoId);
    }

    private function lerPreco(string $texto): float
    {
        $texto = str_replace(['R$', ' '], '', trim($texto));

        if (strpos($texto, ',') !== false) {
            $texto = str_replace('.', '', $texto);
            $texto = str_replace(',', '.', $texto);
        }

        return is_numeric($texto) ? (float) $texto : 0.0;
    }

    private function mensagem(string $tipo, string $texto): void
    {
        $_SESSION['flash_variacao'] = ['tipo' => $tipo, 'texto' => $texto];
    }

    private function pegarFlash(): ?array
    {
        $flash = $_SESSION['flash_variacao'] ?? null;
        unset($_SESSION['flash_variacao']);
        return is_array($flash) ? $flash : null;
    }

    private function redirecionar(int $produtoId, int $variacaoId = 0): void
    {
        $url = 'index.php?controller=variacao&action=index';
        if ($produtoId > 0) {
            $url .= '&produto_id=' . $produtoId;
            if ($variacaoId > 0) {
                $url .= '&id=' . $variacaoId;
            }
        }
        header('Location: ' . $url);
        exit;
    }

    private function check(): void
    {
        if (!isset($_SESSION['usuario_id'])) {
            header('Location: index.php?controller=auth&action=form');
            exit;
        }
    }

    private function onlyAdmin(): void
    {
        if (($_SESSION['perfil'] ?? '') !== 'admin') {
            $this->mensagem('error', 'Acesso negado: somente administradores podem alterar variações.');
            $this->redirecionar((int) ($_REQUEST['produto_id'] ?? 0));
        }
    }
}

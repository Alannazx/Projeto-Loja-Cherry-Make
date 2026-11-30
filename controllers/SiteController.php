 <?php
require_once __DIR__ . '/../models/Produto.php';
require_once __DIR__ . '/../models/Site.php';
require_once __DIR__ . '/../models/Variacao.php';

class SiteController
{
    private Produto $produto;
    private Site $site;

    public function __construct()
    {
        $this->produto = new Produto();
        $this->site = new Site();
    }

    public function index(): void
    {
        $produtos = $this->produto->listarComCategoria(true);
        $categorias = $this->site->listarCategorias();
        try {
            $contagem = (new Variacao())->contagemPorProduto();
        } catch (Throwable $e) {
            error_log('Site: não foi possível contar variações: ' . $e->getMessage());
            $contagem = [];
        }
        foreach ($produtos as &$p) {
            $p['total_variacoes'] = $contagem[(int) ($p['id'] ?? 0)] ?? 0;
        }
        unset($p);

        require __DIR__ . '/../views/site.php';
    }

    public function produto(): void
    {
        header('Content-Type: application/json; charset=utf-8');

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id) {
            http_response_code(400);

            echo json_encode([
                'sucesso' => false,
                'mensagem' => 'Produto inválido.'
            ], JSON_UNESCAPED_UNICODE);

            exit;
        }

        $produto = $this->produto->buscarPorId($id);

        if (!$produto) {
            http_response_code(404);

            echo json_encode([
                'sucesso' => false,
                'mensagem' => 'Produto não encontrado.'
            ], JSON_UNESCAPED_UNICODE);

            exit;
        }

        try {
            $variacoes = (new Variacao())->listarParaSite($id);
        } catch (Throwable $e) {
            error_log('Site: não foi possível carregar variações: ' . $e->getMessage());
            $variacoes = [];
        }

        echo json_encode([
            'sucesso'   => true,
            'produto'   => $produto,
            'variacoes' => $variacoes
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }
}

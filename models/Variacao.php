<?php
require_once __DIR__ . '/../config/db.php';

class Variacao
{
 
    private const PASTA_IMAGENS = __DIR__ . '/../public/uploads/variacoes/';
    private const URL_IMAGENS = 'public/uploads/variacoes/';

    private const EXTENSOES = ['jpg', 'png', 'webp'];
    private const TAMANHO_MAX_IMAGEM = 3 * 1024 * 1024; // 3 MB

    private PDO $conn;

    public function __construct()
    {
        $this->conn = Database::getConnection();
    }

    public function listarProdutos(): array
    {
        return $this->conn->query("
            SELECT p.id, p.nome, p.ativo,
                   COUNT(v.id) AS total_variacoes,
                   COALESCE(SUM(e.quantidade), 0) AS estoque_total
            FROM produto p
            LEFT JOIN variacao v ON v.produto_id = p.id
            LEFT JOIN estoque e ON e.variacao_id = v.id
            GROUP BY p.id, p.nome, p.ativo
            ORDER BY p.nome ASC
        ")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarPorProduto(int $produtoId): array
    {
        $stmt = $this->conn->prepare("
            SELECT v.*,
                   COALESCE(e.quantidade, 0) AS estoque_qtd,
                   COALESCE(e.minimo, 0) AS estoque_minimo
            FROM variacao v
            LEFT JOIN estoque e ON e.variacao_id = v.id
            WHERE v.produto_id = :produto_id
            ORDER BY v.id ASC
        ");
        $stmt->execute([':produto_id' => $produtoId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarPorId(int $id): ?array
    {
        $stmt = $this->conn->prepare("
            SELECT v.*,
                   COALESCE(e.quantidade, 0) AS estoque_qtd,
                   COALESCE(e.minimo, 0) AS estoque_minimo
            FROM variacao v
            LEFT JOIN estoque e ON e.variacao_id = v.id
            WHERE v.id = :id
        ");
        $stmt->execute([':id' => $id]);
        $r = $stmt->fetch(PDO::FETCH_ASSOC);
        return $r ?: null;
    }

    public function contarPorProduto(int $produtoId): int
    {
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM variacao WHERE produto_id = :id");
        $stmt->execute([':id' => $produtoId]);
        return (int) $stmt->fetchColumn();
    }

    public function contagemPorProduto(): array
    {
        $linhas = $this->conn
            ->query("SELECT produto_id, COUNT(*) AS total FROM variacao GROUP BY produto_id")
            ->fetchAll(PDO::FETCH_ASSOC);

        $mapa = [];
        foreach ($linhas as $l) {
            $mapa[(int) $l['produto_id']] = (int) $l['total'];
        }
        return $mapa;
    }

    public function listarParaSite(int $produtoId): array
    {
        $saida = [];
        foreach ($this->listarPorProduto($produtoId) as $v) {
            $preco = (float) $v['preco'];
            $saida[] = [
                'id'          => (int) $v['id'],
                'sku'         => (string) $v['sku'],
                'tamanho'     => $v['tamanho'] !== null ? (string) $v['tamanho'] : '',
                'cor'         => $v['cor'] !== null ? (string) $v['cor'] : '',
                'rotulo'      => self::rotulo($v),
                'preco'       => number_format($preco, 2, '.', ''),
                'preco_texto' => number_format($preco, 2, ',', '.'),
                'estoque'     => max(0, (int) $v['estoque_qtd']),
                'imagem'      => self::imagemUrl((int) $v['id']),
            ];
        }
        return $saida;
    }

    public function inserir(int $produtoId, ?string $tamanho, ?string $cor, string $sku, float $preco): int
    {
        $stmt = $this->conn->prepare("
            INSERT INTO variacao (produto_id, tamanho, cor, sku, preco)
            VALUES (:produto_id, :tamanho, :cor, :sku, :preco)
        ");
        $stmt->execute([
            ':produto_id' => $produtoId,
            ':tamanho'    => $tamanho,
            ':cor'        => $cor,
            ':sku'        => $sku,
            ':preco'      => $preco,
        ]);
        return (int) $this->conn->lastInsertId();
    }

    public function atualizar(int $id, ?string $tamanho, ?string $cor, string $sku, float $preco): void
    {
        $stmt = $this->conn->prepare("
            UPDATE variacao
            SET tamanho = :tamanho, cor = :cor, sku = :sku, preco = :preco
            WHERE id = :id
        ");
        $stmt->execute([
            ':id'      => $id,
            ':tamanho' => $tamanho,
            ':cor'     => $cor,
            ':sku'     => $sku,
            ':preco'   => $preco,
        ]);
    }

    public function deletar(int $id): void
    {
        $stmt = $this->conn->prepare("DELETE FROM variacao WHERE id = :id");
        $stmt->execute([':id' => $id]);
    }

    public function salvarEstoque(int $variacaoId, int $quantidade, int $minimo = 0): void
    {
        $stmt = $this->conn->prepare("
            INSERT INTO estoque (variacao_id, quantidade, minimo)
            VALUES (:variacao_id, :quantidade, :minimo)
            ON DUPLICATE KEY UPDATE quantidade = VALUES(quantidade), minimo = VALUES(minimo)
        ");
        $stmt->execute([
            ':variacao_id' => $variacaoId,
            ':quantidade'  => max(0, $quantidade),
            ':minimo'      => max(0, $minimo),
        ]);
    }

    public function atualizarEstoqueDoProduto(int $produtoId): void
    {
        $stmt = $this->conn->prepare("
            UPDATE produto p
            INNER JOIN (
                SELECT v.produto_id, COALESCE(SUM(e.quantidade), 0) AS total
                FROM variacao v
                LEFT JOIN estoque e ON e.variacao_id = v.id
                WHERE v.produto_id = :produto_id
                GROUP BY v.produto_id
            ) t ON t.produto_id = p.id
            SET p.estoque = t.total
        ");
        $stmt->execute([':produto_id' => $produtoId]);
    }

    public function sincronizarComProduto(int $produtoId, float $preco, int $estoque): void
    {
        $variacoes = $this->listarPorProduto($produtoId);
        $total = count($variacoes);

        if ($total === 0) {
            $novaId = $this->inserir($produtoId, null, null, $this->gerarSkuPadrao($produtoId), $preco);
            $this->salvarEstoque($novaId, $estoque, 0);
        } elseif ($total === 1) {
            $v = $variacoes[0];
            $this->atualizar(
                (int) $v['id'],
                $v['tamanho'] !== null ? (string) $v['tamanho'] : null,
                $v['cor'] !== null ? (string) $v['cor'] : null,
                (string) $v['sku'],
                $preco
            );
            $this->salvarEstoque((int) $v['id'], $estoque, (int) $v['estoque_minimo']);
        }

        $this->atualizarEstoqueDoProduto($produtoId);
    }

    private function gerarSkuPadrao(int $produtoId): string
    {
        $stmt = $this->conn->prepare("SELECT sku FROM produto WHERE id = :id");
        $stmt->execute([':id' => $produtoId]);
        $skuProduto = trim((string) $stmt->fetchColumn());

        $candidatos = [];
        if ($skuProduto !== '') {
            $candidatos[] = substr($skuProduto, 0, 50);
        }
        $candidatos[] = 'CM-' . $produtoId;

        $existe = $this->conn->prepare("SELECT COUNT(*) FROM variacao WHERE sku = :sku");
        foreach ($candidatos as $sku) {
            $existe->execute([':sku' => $sku]);
            if ((int) $existe->fetchColumn() === 0) {
                return $sku;
            }
        }

        return 'CM-' . $produtoId . '-' . substr(uniqid(), -5);
    }

    public static function rotulo(array $variacao): string
    {
        $partes = [];
        foreach (['tamanho', 'cor'] as $campo) {
            $valor = trim((string) ($variacao[$campo] ?? ''));
            if ($valor !== '') {
                $partes[] = $valor;
            }
        }
        return implode(' / ', $partes);
    }

    public static function imagemUrl(int $variacaoId): ?string
    {
        foreach (self::EXTENSOES as $ext) {
            $arquivo = self::PASTA_IMAGENS . $variacaoId . '.' . $ext;
            if (is_file($arquivo)) {
                return self::URL_IMAGENS . $variacaoId . '.' . $ext . '?v=' . (int) @filemtime($arquivo);
            }
        }
        return null;
    }

    public static function salvarImagem(int $variacaoId, ?array $arquivo): ?string
    {
        if ($arquivo === null || ($arquivo['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        $erro = (int) $arquivo['error'];
        if ($erro === UPLOAD_ERR_INI_SIZE || $erro === UPLOAD_ERR_FORM_SIZE) {
            return 'A imagem é grande demais (máximo de 3 MB).';
        }
        if ($erro !== UPLOAD_ERR_OK) {
            return 'Não foi possível enviar a imagem. Tente novamente.';
        }
        if (($arquivo['size'] ?? 0) > self::TAMANHO_MAX_IMAGEM) {
            return 'A imagem é grande demais (máximo de 3 MB).';
        }

        $tmp = $arquivo['tmp_name'];
        $info = @getimagesize($tmp);
        $mime = is_array($info) ? ($info['mime'] ?? '') : '';
        $ext = null;
        if ($mime === 'image/jpeg') {
            $ext = 'jpg';
        } elseif ($mime === 'image/png') {
            $ext = 'png';
        } elseif ($mime === 'image/webp') {
            $ext = 'webp';
        }
        if ($ext === null) {
            return 'Envie uma imagem JPG, PNG ou WEBP.';
        }

        if (!is_dir(self::PASTA_IMAGENS) && !@mkdir(self::PASTA_IMAGENS, 0755, true) && !is_dir(self::PASTA_IMAGENS)) {
            return 'Não foi possível criar a pasta public/uploads/variacoes. Crie a pasta e libere a escrita nela.';
        }

        self::removerImagem($variacaoId); // tira a versão anterior (pode ter outra extensão)

        $destino = self::PASTA_IMAGENS . $variacaoId . '.' . $ext;
        if (!@move_uploaded_file($tmp, $destino)) {
            return 'Não foi possível gravar a imagem. Confira se a pasta public/uploads/variacoes aceita escrita.';
        }
        @chmod($destino, 0644);

        return null;
    }

    public static function removerImagem(int $variacaoId): void
    {
        foreach (self::EXTENSOES as $ext) {
            $arquivo = self::PASTA_IMAGENS . $variacaoId . '.' . $ext;
            if (is_file($arquivo)) {
                @unlink($arquivo);
            }
        }
    }
}

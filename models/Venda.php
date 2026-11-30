<?php
require_once __DIR__ . '/../config/db.php';

class Venda
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = Database::getConnection();
    }

   
    public function listarClientes(): array
    {
        return $this->conn
            ->query("SELECT id, nome, cpf FROM cliente ORDER BY nome ASC")
            ->fetchAll();
    }

    public function listarVariacoesComEstoque(): array
    {
        return $this->conn->query("
            SELECT v.id, v.produto_id, v.sku, v.tamanho, v.cor, v.preco,
                   p.nome AS produto_nome,
                   COALESCE(e.quantidade, 0) AS estoque_qtd
            FROM variacao v
            INNER JOIN produto p ON p.id = v.produto_id
            LEFT JOIN estoque e ON e.variacao_id = v.id
            WHERE p.ativo = 1
            ORDER BY p.nome ASC, v.sku ASC
        ")->fetchAll();
    }

    public function listarProdutos(): array
    {
        return $this->conn
            ->query("SELECT id, nome FROM produto WHERE ativo = 1 ORDER BY nome ASC")
            ->fetchAll();
    }

    public function listarVendedores(): array
    {
        return $this->conn->query("
            SELECT id, nome
            FROM usuario
            WHERE LOWER(perfil) IN ('admin', 'adm', 'administrador')
            ORDER BY nome ASC
        ")->fetchAll();
    }

    public function listarRecentes(int $limite = 30): array
    {
        $stmt = $this->conn->prepare("
            SELECT v.id, v.data, v.status, v.valor_total,
                   c.nome AS cliente_nome,
                   u.nome AS vendedor_nome,
                   nf.id AS nota_id,
                   nf.numero AS nota_numero
            FROM venda v
            LEFT JOIN cliente c ON c.id = v.cliente_id
            LEFT JOIN usuario u ON u.id = v.usuario_id
            LEFT JOIN nota_fiscal_venda nf ON nf.venda_id = v.id
            ORDER BY v.id DESC
            LIMIT :limite
        ");
        $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function buscarPorId(int $id): ?array
    {
        $stmt = $this->conn->prepare("
            SELECT v.id, v.usuario_id, v.cliente_id, v.data, v.status, v.valor_total,
                   c.nome AS cliente_nome,
                   c.cpf AS cliente_cpf,
                   u.nome AS vendedor_nome
            FROM venda v
            LEFT JOIN cliente c ON c.id = v.cliente_id
            LEFT JOIN usuario u ON u.id = v.usuario_id
            WHERE v.id = :id
        ");
        $stmt->execute([':id' => $id]);
        $venda = $stmt->fetch();

        if (!$venda) {
            return null;
        }

        $stmtItens = $this->conn->prepare("
            SELECT vi.id, vi.variacao_id, vi.quantidade, vi.preco_unitario,
                   var.sku, var.tamanho, var.cor,
                   p.nome AS produto_nome
            FROM venda_item vi
            INNER JOIN variacao var ON var.id = vi.variacao_id
            INNER JOIN produto p ON p.id = var.produto_id
            WHERE vi.venda_id = :venda_id
            ORDER BY vi.id ASC
        ");
        $stmtItens->execute([':venda_id' => $id]);
        $venda['itens'] = $stmtItens->fetchAll();

        return $venda;
    }

    public function buscarClientePorCpf(string $cpfDigitos): ?array
    {
        $stmt = $this->conn->query("SELECT id, nome, cpf FROM cliente");
        foreach ($stmt->fetchAll() as $cliente) {
            if (preg_replace('/\D+/', '', (string) $cliente['cpf']) === $cpfDigitos) {
                return $cliente;
            }
        }
        return null;
    }

    public function registrar(int $usuarioId, int $clienteId, array $itens, ?array $novoCliente = null): int
    {
       $quantidades = [];
        foreach ($itens as $item) {
            $variacaoId = (int) ($item['variacao_id'] ?? 0);
            $quantidade = (int) ($item['quantidade'] ?? 0);
            if ($variacaoId <= 0 || $quantidade <= 0) {
                continue;
            }
            $quantidades[$variacaoId] = ($quantidades[$variacaoId] ?? 0) + $quantidade;
        }

        if (empty($quantidades)) {
            throw new InvalidArgumentException("Informe ao menos um item com quantidade maior que zero.");
        }

        $this->conn->beginTransaction();

        try {
            if ($clienteId <= 0 && $novoCliente !== null) {
                $stmtNovo = $this->conn->prepare("INSERT INTO cliente (nome, cpf) VALUES (:nome, :cpf)");
                $stmtNovo->execute([
                    ':nome' => $novoCliente['nome'],
                    ':cpf'  => $novoCliente['cpf'],
                ]);
                $clienteId = (int) $this->conn->lastInsertId();
            }

            $stmtCliente = $this->conn->prepare("SELECT id FROM cliente WHERE id = :id");
            $stmtCliente->execute([':id' => $clienteId]);
            if (!$stmtCliente->fetch()) {
                throw new RuntimeException("Cliente não encontrado.");
            }

            $stmtVariacao = $this->conn->prepare("
                SELECT v.id, v.sku, v.preco, p.nome AS produto_nome, p.ativo,
                       COALESCE(e.quantidade, 0) AS estoque_qtd
                FROM variacao v
                INNER JOIN produto p ON p.id = v.produto_id
                LEFT JOIN estoque e ON e.variacao_id = v.id
                WHERE v.id = :id
                FOR UPDATE
            ");

            $linhas = [];
            $valorTotal = 0.0;

            foreach ($quantidades as $variacaoId => $quantidade) {
                $stmtVariacao->execute([':id' => $variacaoId]);
                $variacao = $stmtVariacao->fetch();
                $stmtVariacao->closeCursor();

                if (!$variacao) {
                    throw new RuntimeException("Uma das variações informadas não existe mais.");
                }
                if ((int) $variacao['ativo'] !== 1) {
                    throw new RuntimeException("O produto {$variacao['produto_nome']} está inativo e não pode ser vendido.");
                }

                $disponivel = (int) $variacao['estoque_qtd'];
                if ($quantidade > $disponivel) {
                    throw new RuntimeException(
                        "Estoque insuficiente para {$variacao['produto_nome']} ({$variacao['sku']}): "
                        . "disponível {$disponivel} un., solicitado {$quantidade} un."
                    );
                }

                $precoUnitario = round((float) $variacao['preco'], 2);
                $valorTotal += $quantidade * $precoUnitario;

                $linhas[] = [
                    'variacao_id'    => (int) $variacao['id'],
                    'quantidade'     => $quantidade,
                    'preco_unitario' => $precoUnitario,
                ];
            }

            $stmtVenda = $this->conn->prepare("
                INSERT INTO venda (usuario_id, cliente_id, data, status, valor_total)
                VALUES (:usuario_id, :cliente_id, NOW(), 'finalizada', :valor_total)
            ");
            $stmtVenda->execute([
                ':usuario_id'  => $usuarioId,
                ':cliente_id'  => $clienteId,
                ':valor_total' => round($valorTotal, 2),
            ]);
            $vendaId = (int) $this->conn->lastInsertId();

            $stmtItem = $this->conn->prepare("
                INSERT INTO venda_item (venda_id, variacao_id, quantidade, preco_unitario)
                VALUES (:venda_id, :variacao_id, :quantidade, :preco_unitario)
            ");
            $stmtBaixa = $this->conn->prepare("
                UPDATE estoque
                SET quantidade = quantidade - :quantidade
                WHERE variacao_id = :variacao_id
            ");
            $stmtMov = $this->conn->prepare("
                INSERT INTO movimento_estoque (variacao_id, tipo, quantidade, origem, origem_id, data)
                VALUES (:variacao_id, 'saida', :quantidade, 'venda', :origem_id, NOW())
            ");

            foreach ($linhas as $linha) {
                $stmtItem->execute([
                    ':venda_id'       => $vendaId,
                    ':variacao_id'    => $linha['variacao_id'],
                    ':quantidade'     => $linha['quantidade'],
                    ':preco_unitario' => $linha['preco_unitario'],
                ]);

                $stmtBaixa->execute([
                    ':quantidade'  => $linha['quantidade'],
                    ':variacao_id' => $linha['variacao_id'],
                ]);

                $stmtMov->execute([
                    ':variacao_id' => $linha['variacao_id'],
                    ':quantidade'  => $linha['quantidade'],
                    ':origem_id'   => $vendaId,
                ]);
            }

            $stmtSync = $this->conn->prepare("
                UPDATE produto p
                INNER JOIN variacao v ON v.produto_id = p.id
                SET p.estoque = (
                    SELECT COALESCE(SUM(e.quantidade), 0)
                    FROM variacao v2
                    LEFT JOIN estoque e ON e.variacao_id = v2.id
                    WHERE v2.produto_id = p.id
                )
                WHERE v.id = :variacao_id
            ");
            foreach ($linhas as $linha) {
                $stmtSync->execute([':variacao_id' => $linha['variacao_id']]);
            }

            $this->conn->commit();
            return $vendaId;

        } catch (Throwable $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            throw $e;
        }
    }
}

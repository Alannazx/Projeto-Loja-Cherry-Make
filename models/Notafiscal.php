<?php
require_once __DIR__ . '/../config/db.php';

class NotaFiscal
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = Database::getConnection();
    }

    public static function dadosEmitente(): array
    {
        return [
            'nome'     => 'CHERRY MAKE LTDA',
            'documento' => 'CNPJ: 00.000.000/0001-00',
            'endereco' => 'Rua Principal, 123 - Centro - Cidade/UF',
        ];
    }

    public function listarVendasComNota(int $limite = 100): array
    {
        $stmt = $this->conn->prepare("
            SELECT v.id, v.data, v.valor_total,
                   c.nome AS cliente_nome,
                   nf.id AS nota_id,
                   nf.numero AS nota_numero,
                   nf.serie AS nota_serie,
                   nf.modelo AS nota_modelo,
                   nf.data_emissao AS nota_data_emissao
            FROM venda v
            LEFT JOIN cliente c ON c.id = v.cliente_id
            LEFT JOIN nota_fiscal_venda nf ON nf.venda_id = v.id
            WHERE v.status = 'finalizada'
            ORDER BY v.id DESC
            LIMIT :limite
        ");
        $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function buscarPorVenda(int $vendaId): ?array
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM nota_fiscal_venda WHERE venda_id = :venda_id"
        );
        $stmt->execute([':venda_id' => $vendaId]);
        $r = $stmt->fetch();
        return $r ?: null;
    }

    public function emitirParaVenda(int $vendaId, string $modelo = 'NFCe', string $serie = '1'): int
    {
        $this->conn->beginTransaction();

        try {
            $stmtVenda = $this->conn->prepare(
                "SELECT id, status, valor_total FROM venda WHERE id = :id FOR UPDATE"
            );
            $stmtVenda->execute([':id' => $vendaId]);
            $venda = $stmtVenda->fetch();

            if (!$venda) {
                throw new InvalidArgumentException("Venda não encontrada.");
            }
            if ($venda['status'] !== 'finalizada') {
                throw new RuntimeException("Só é possível emitir nota de venda finalizada.");
            }

            $jaEmitida = $this->buscarPorVenda($vendaId);
            if ($jaEmitida) {
                throw new RuntimeException("Esta venda já possui nota fiscal emitida (nº {$jaEmitida['numero']}).");
            }

            $numero = $this->proximoNumero('nota_fiscal_venda', $modelo, $serie);

            $stmt = $this->conn->prepare("
                INSERT INTO nota_fiscal_venda (venda_id, modelo, serie, numero, data_emissao, valor_total)
                VALUES (:venda_id, :modelo, :serie, :numero, CURDATE(), :valor_total)
            ");
            $stmt->execute([
                ':venda_id'    => $vendaId,
                ':modelo'      => $modelo,
                ':serie'       => $serie,
                ':numero'      => $numero,
                ':valor_total' => $venda['valor_total'],
            ]);

            $notaId = (int) $this->conn->lastInsertId();
            $this->conn->commit();
            return $notaId;

        } catch (Throwable $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            throw $e;
        }
    }

    private function proximoNumero(string $tabela, string $modelo, string $serie): string
    {
        $stmt = $this->conn->prepare("
            SELECT MAX(CAST(numero AS UNSIGNED)) AS ultimo
            FROM {$tabela}
            WHERE modelo = :modelo AND serie = :serie
        ");
        $stmt->execute([':modelo' => $modelo, ':serie' => $serie]);
        $ultimo = (int) ($stmt->fetch()['ultimo'] ?? 0);

        return (string) ($ultimo + 1);
    }
}

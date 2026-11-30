<?php

$timestampVenda = !empty($venda['data']) ? strtotime($venda['data']) : time();
$dataVendaFormatada = date('d/m/Y', $timestampVenda);
$horaVendaFormatada = date('H:i:s', $timestampVenda);
$emitente = $emitente ?? [];
?>
<!doctype html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nota Fiscal de Venda - Nº <?= htmlspecialchars($nota['numero']) ?></title>
    <link rel="stylesheet" href="public/assets/css/cherry.css">
</head>
    
    
<link
    rel="icon"
    href="<?= $baseUrl ?>/public/assets/img/cherry.png"
>


<body class="pg-nota_fiscal_venda nf-body">

    <div class="nf-container">

        <header class="nf-cabecalho">
            <div class="nf-emitente">
                <h1 class="nf-emitente-nome"><?= htmlspecialchars($emitente['nome'] ?? 'EMITENTE') ?></h1>
                <p class="nf-emitente-documento"><?= htmlspecialchars($emitente['documento'] ?? '') ?></p>
                <p class="nf-emitente-endereco"><?= htmlspecialchars($emitente['endereco'] ?? '') ?></p>
            </div>

            <div class="nf-documento-info">
                <h2 class="nf-documento-titulo">NOTA FISCAL</h2>
                <div class="nf-documento-dados">
                    <p class="nf-dado-linha"><strong>NÚMERO:</strong> <?= htmlspecialchars($nota['numero']) ?></p>
                    <p class="nf-dado-linha"><strong>SÉRIE:</strong> <?= htmlspecialchars($nota['serie']) ?></p>
                    <p class="nf-dado-linha"><strong>MODELO:</strong> <?= htmlspecialchars($nota['modelo']) ?></p>
                </div>
            </div>
        </header>


        <section class="nf-emissao">
            <div class="nf-emissao-bloco">
                <span class="nf-emissao-label">DATA DA VENDA</span>
                <span class="nf-emissao-valor"><?= $dataVendaFormatada ?></span>
            </div>
            <div class="nf-emissao-bloco">
                <span class="nf-emissao-label">HORA DA VENDA</span>
                <span class="nf-emissao-valor"><?= $horaVendaFormatada ?></span>
            </div>
            <div class="nf-emissao-bloco">
                <span class="nf-emissao-label">REFERÊNCIA VENDA</span>
                <span class="nf-emissao-valor">#<?= (int) $venda['id'] ?></span>
            </div>
            <div class="nf-emissao-bloco">
                <span class="nf-emissao-label">CLIENTE</span>
                <span class="nf-emissao-valor"><?= htmlspecialchars($venda['cliente_nome'] ?? 'Não informado') ?></span>
            </div>
        </section>


        <main class="nf-conteudo">
            <table class="nf-tabela-produtos">
                <thead>
                    <tr>
                        <th class="nf-th-codigo">CÓDIGO / SKU</th>
                        <th class="nf-th-descricao">DESCRIÇÃO DO PRODUTO VENDIDO</th>
                        <th class="nf-th-qtd">QTD</th>
                        <th class="nf-th-valor-uni">V. UNITÁRIO</th>
                        <th class="nf-th-valor-tot">V. TOTAL</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (($venda['itens'] ?? []) as $item): ?>
                        <?php
                            $quantidade    = (int) $item['quantidade'];
                            $precoUnitario = (float) $item['preco_unitario'];
                            $subtotal      = $quantidade * $precoUnitario;

                            $detalhes = [];
                            if (!empty($item['tamanho'])) $detalhes[] = 'Tam: ' . $item['tamanho'];
                            if (!empty($item['cor']))     $detalhes[] = 'Cor: ' . $item['cor'];
                            $sufixo = $detalhes ? ' (' . implode(' / ', $detalhes) . ')' : '';
                        ?>
                        <tr>
                            <td class="nf-td-codigo"><?= htmlspecialchars($item['sku']) ?></td>
                            <td class="nf-td-descricao"><?= htmlspecialchars($item['produto_nome'] . $sufixo) ?></td>
                            <td class="nf-td-qtd"><?= $quantidade ?></td>
                            <td class="nf-td-valor-uni">R$ <?= number_format($precoUnitario, 2, ',', '.') ?></td>
                            <td class="nf-td-valor-tot">R$ <?= number_format($subtotal, 2, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </main>

       
        <footer class="nf-rodape">
            <div class="nf-total-bloco">
                <span class="nf-total-label">VALOR TOTAL DA NOTA</span>
                <span class="nf-total-valor">R$ <?= number_format((float) $nota['valor_total'], 2, ',', '.') ?></span>
            </div>
        </footer>

      
        <div class="nf-botoes no-print">
            <a class="nf-btn-imprimir" href="index.php?controller=notafiscal&amp;action=pdf&amp;venda_id=<?= (int) $venda['id'] ?>">Baixar PDF</a>
            <button class="nf-btn-imprimir" type="button" onclick="window.print()">Imprimir Nota Fiscal</button>
            <a class="nf-btn-imprimir" href="index.php?controller=notafiscal&amp;action=index">Voltar às notas</a>
        </div>

    </div>

</body>

</html>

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
    <title>Nota Fiscal de Venda - Nº <?= htmlspecialchars($nota['numero']) ?></title>
    
<link
    rel="icon"
    href="<?= $baseUrl ?>/public/assets/img/cherry.png"
>

    <style>
        @page { margin: 28px 30px; }
        body {
            font-family: "DejaVu Sans", Arial, sans-serif;
            font-size: 10px;
            color: #000000;
            margin: 0;
        }
        table { border-collapse: collapse; }
        .borda-total { border: 2px solid #000000; }
        .titulo-emitente { font-size: 14px; font-weight: bold; margin: 0 0 4px 0; }
        .texto-pequeno { font-size: 9px; color: #333333; margin: 0 0 2px 0; }
        .doc-titulo {
            font-size: 11px; font-weight: bold; color: #ffffff;
            background-color: #333333; text-align: center; padding: 5px 0;
            letter-spacing: 1px;
        }
        .doc-linha { font-size: 9px; margin: 0 0 3px 0; }
        .rot-label { font-size: 7px; font-weight: bold; color: #555555; margin: 0 0 2px 0; }
        .rot-valor { font-size: 10px; font-weight: bold; }
        .cel { padding: 6px; vertical-align: top; }
        .th {
            border: 1px solid #000000; background-color: #f2f2f2;
            font-size: 8px; font-weight: bold; padding: 6px; text-align: left;
        }
        .td {
            border: 1px solid #000000; padding: 6px; font-size: 9px; vertical-align: top;
        }
        .c { text-align: center; }
        .d { text-align: right; }
        .total-label { font-size: 8px; font-weight: bold; color: #333333; margin: 0 0 2px 0; }
        .total-valor { font-size: 14px; font-weight: bold; }
    </style>
</head>
<body>


<table width="100%" class="borda-total" cellpadding="0" cellspacing="0">
    <tr>
        <td style="padding: 12px;">

         
            <table width="100%" cellpadding="0" cellspacing="0" style="border-bottom: 2px solid #000000;">
                <tr>
                    <td style="padding-bottom: 12px; padding-right: 12px; vertical-align: top;">
                        <p class="titulo-emitente"><?= htmlspecialchars($emitente['nome'] ?? 'EMITENTE') ?></p>
                        <p class="texto-pequeno"><?= htmlspecialchars($emitente['documento'] ?? '') ?></p>
                        <p class="texto-pequeno"><?= htmlspecialchars($emitente['endereco'] ?? '') ?></p>
                    </td>
                    <td width="200" style="padding-bottom: 12px; vertical-align: top;">
                        <table width="200" cellpadding="0" cellspacing="0" style="border: 1px solid #000000;">
                            <tr><td class="doc-titulo">NOTA FISCAL</td></tr>
                            <tr>
                                <td style="padding: 8px; background-color: #f9f9f9;">
                                    <p class="doc-linha"><strong>NÚMERO:</strong> <?= htmlspecialchars($nota['numero']) ?></p>
                                    <p class="doc-linha"><strong>SÉRIE:</strong> <?= htmlspecialchars($nota['serie']) ?></p>
                                    <p class="doc-linha"><strong>MODELO:</strong> <?= htmlspecialchars($nota['modelo']) ?></p>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>

            
            <table width="100%" cellpadding="0" cellspacing="0" style="border-bottom: 1px solid #000000; margin-top: 4px;">
                <tr>
                    <td class="cel" width="25%" style="border-right: 1px solid #000000;">
                        <p class="rot-label">DATA DA VENDA</p>
                        <p class="rot-valor"><?= $dataVendaFormatada ?></p>
                    </td>
                    <td class="cel" width="25%" style="border-right: 1px solid #000000;">
                        <p class="rot-label">HORA DA VENDA</p>
                        <p class="rot-valor"><?= $horaVendaFormatada ?></p>
                    </td>
                    <td class="cel" width="20%" style="border-right: 1px solid #000000;">
                        <p class="rot-label">REFERÊNCIA VENDA</p>
                        <p class="rot-valor">#<?= (int) $venda['id'] ?></p>
                    </td>
                    <td class="cel" width="30%">
                        <p class="rot-label">CLIENTE</p>
                        <p class="rot-valor"><?= htmlspecialchars($venda['cliente_nome'] ?? 'Não informado') ?></p>
                    </td>
                </tr>
            </table>

           
            <table width="100%" cellpadding="0" cellspacing="0" style="margin-top: 14px;">
                <thead>
                    <tr>
                        <th class="th c" width="13%">CÓDIGO / SKU</th>
                        <th class="th" width="47%">DESCRIÇÃO DO PRODUTO VENDIDO</th>
                        <th class="th c" width="9%">QTD</th>
                        <th class="th d" width="15%">V. UNITÁRIO</th>
                        <th class="th d" width="16%">V. TOTAL</th>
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
                            <td class="td c"><?= htmlspecialchars($item['sku']) ?></td>
                            <td class="td"><?= htmlspecialchars($item['produto_nome'] . $sufixo) ?></td>
                            <td class="td c"><?= $quantidade ?></td>
                            <td class="td d">R$ <?= number_format($precoUnitario, 2, ',', '.') ?></td>
                            <td class="td d">R$ <?= number_format($subtotal, 2, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

          
            <table width="100%" cellpadding="0" cellspacing="0" style="margin-top: 14px;">
                <tr>
                    <td></td>
                    <td width="220">
                        <table width="220" cellpadding="0" cellspacing="0" style="border: 2px solid #000000;">
                            <tr>
                                <td style="padding: 8px; background-color: #f2f2f2; text-align: right;">
                                    <p class="total-label">VALOR TOTAL DA NOTA</p>
                                    <p class="total-valor">R$ <?= number_format((float) $nota['valor_total'], 2, ',', '.') ?></p>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>

        </td>
    </tr>
</table>

</body>
</html>

<?php

$nome      = $_SESSION['nome'] ?? 'Usuário';
$perfil    = $_SESSION['perfil'] ?? 'vendedor';
$produtos  = $produtos ?? [];
$vendedores = $vendedores ?? [];
$variacoes = $variacoes ?? [];
$vendas    = $vendas ?? [];
$flash     = $flash ?? null;
?>
<!doctype html>
<html lang="pt-br">

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link
        rel="icon"
        href="public/assets/img/cherry.png"
    >

    <title>Vendas | Cherry Make</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:wght@500;600&family=Poppins:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="public/assets/css/cherry.css">

    <style>
        .pg-vendas .pdv-cliente { display: grid; grid-template-columns: 1fr; gap: 16px; margin-top: 16px; }
        .pg-vendas .pdv-cliente .pdv-input { width: 100%; box-sizing: border-box; }
        .pg-vendas .select-produto, .pg-vendas .select-variacao { width: 100%; min-width: 170px; }
        .pg-vendas .btn-mais { margin-top: 14px; }
    </style>

</head>

<body class="pg-vendas">

<div class="container">

    <header class="topbar">

        <div class="brand">

            <a href="javascript:history.back()" class="back-button" title="Voltar" aria-label="Voltar">
                ‹
            </a>

            <div class="brand-logo">
                <img src="public/assets/img/cherry2.png" alt="Cherry Make">
            </div>

            <div>
                <h1>Cherry Make</h1>
                <small>Terminal de Caixa (PDV)</small>
            </div>

        </div>

        <div class="pill">
            Logado como <strong><?= htmlspecialchars($nome) ?></strong>
            (<?= htmlspecialchars($perfil) ?>)
            &bull; <a href="index.php?controller=auth&amp;action=logout">Sair</a>
        </div>

    </header>

    <main class="content">

        <section class="welcome">

            <div>
                <h2>Caixa <span>PDV</span></h2>
                <p>Atendimento de balcão e fechamento de venda.</p>
                <div class="decoracao"></div>
            </div>

            <div class="logo-destaque">
                <img src="public/assets/img/cherrysemfundo.png" alt="Cherry Make">
            </div>

        </section>

        <nav class="pdv-links">
            <a class="btn btn-secundario" href="index.php?controller=notafiscal&amp;action=index">Notas fiscais</a>
            <a class="btn btn-secundario" href="index.php?controller=auth&amp;action=dashboard">Voltar ao dashboard</a>
        </nav>

        <?php if (!empty($flash)): ?>
            <div class="pdv-alerta <?= ($flash['tipo'] ?? '') === 'success' ? 'pdv-alerta-sucesso' : 'pdv-alerta-erro' ?>">
                <?= htmlspecialchars($flash['texto'] ?? '') ?>
            </div>
        <?php endif; ?>



        <form method="POST" action="index.php?controller=venda&amp;action=salvar" id="form-caixa">

            <div class="pdv-grid">

                

                <section class="box">

                    <div class="box-title">
                        <span>🍒</span>
                        1. Identificação &amp; Itens
                    </div>

                    <div class="field">
                        <label for="cliente_cpf">CPF do cliente comprador</label>
                        <div class="pdv-busca">
                            <input class="pdv-input" type="text" id="cliente_cpf" name="cliente_cpf"
                                   placeholder="Somente números" maxlength="14" inputmode="numeric" required>
                            <button type="button" class="btn btn-clear-inline" id="btn-buscar-cpf">Buscar</button>
                        </div>
                        <small id="msg-busca-cpf" class="pdv-msg"></small>
                    </div>

                    <div class="pdv-cliente">
                        <div class="field">
                            <label for="cliente_nome">Nome do cliente comprador</label>
                            <input class="pdv-input" type="text" id="cliente_nome" name="cliente_nome"
                                   placeholder="Nome completo" maxlength="100" required>
                        </div>

                        <div class="field">
                            <label for="vendedor_id">Vendedor</label>
                            <select id="vendedor_id" name="vendedor_id" required>
                                <option value="">-- Selecione o vendedor --</option>
                                <?php foreach ($vendedores as $vend): ?>
                                    <option value="<?= (int) $vend['id'] ?>"><?= htmlspecialchars($vend['nome']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <h3 class="pdv-subtitulo">Passagem de produtos</h3>

                    <div class="table-wrap">
                        <table class="pdv-table" id="tabela-itens">
                            <thead>
                                <tr>
                                    <th>Produto</th>
                                    <th>Variação (SKU)</th>
                                    <th class="pdv-c" style="width:95px;">Estoque</th>
                                    <th style="width:100px;">Qtd</th>
                                    <th style="width:120px;">Preço (R$)</th>
                                    <th style="width:130px;">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php for ($linha = 0; $linha < 5; $linha++): ?>
                                <tr>
                                    <td>
                                        <select class="select-produto">
                                            <option value="">-- Nenhum item --</option>
                                            <?php foreach ($produtos as $p): ?>
                                                <option value="<?= (int) $p['id'] ?>"><?= htmlspecialchars($p['nome']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                    <td>
                                        <select class="select-variacao" name="variacao_id[]">
                                            <option value="" data-preco="0" data-estoque="0">-- Variação --</option>
                                            <?php foreach ($variacoes as $v): ?>
                                                <option value="<?= (int) $v['id'] ?>"
                                                        data-produto="<?= (int) $v['produto_id'] ?>"
                                                        data-preco="<?= number_format((float) $v['preco'], 2, '.', '') ?>"
                                                        data-estoque="<?= (int) $v['estoque_qtd'] ?>">
                                                    <?= htmlspecialchars($v['sku']) ?>
                                                    <?php $rot = trim(implode(' / ', array_filter([(string) ($v['tamanho'] ?? ''), (string) ($v['cor'] ?? '')], 'strlen'))); ?>
                                                    <?= $rot !== '' ? '(' . htmlspecialchars($rot) . ')' : '' ?>
                                                    | Estoque: <?= (int) $v['estoque_qtd'] ?> un.
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                    <td class="pdv-c">
                                        <span class="badge-estoque badge-empty cell-estoque">-</span>
                                    </td>
                                    <td>
                                        <input class="pdv-input pdv-qtd input-qtd" type="number" min="0" step="1"
                                               name="quantidade[]" value="0">
                                    </td>
                                    <td>
                                        <span class="cell-preco pdv-preco">—</span>
                                    </td>
                                    <td class="cell-subtotal pdv-destaque">R$ 0,00</td>
                                </tr>
                                <?php endfor; ?>
                            </tbody>
                        </table>
                    </div>

                    <button type="button" class="btn btn-secundario btn-mais" id="btn-mais-item">+ Adicionar mais produtos</button>

                    <p class="pdv-nota">
                        O preço vem do cadastro da variação e é calculado pelo sistema.
                        Quantidade acima do estoque bloqueia a venda.
                    </p>

                </section>



                <aside class="pdv-lateral">

                    <div class="visor-caixa">

                        <div class="visor-label">Total a pagar</div>

                        <div class="visor-valor" id="total-geral-display">R$ 0,00</div>

                        <div class="visor-info">
                            <div>
                                <span>Operador</span>
                                <strong><?= htmlspecialchars($nome) ?></strong>
                            </div>
                            <div>
                                <span>Unidades</span>
                                <strong id="total-itens-count">0 un.</strong>
                            </div>
                        </div>

                        <button class="btn btn-add btn-finalizar" type="submit">
                            🛒 Finalizar venda
                        </button>

                    </div>

                    <div id="msg-form" class="pdv-msg-form" role="alert"></div>

                </aside>

            </div>

        </form>


        

        <section class="box">

            <div class="box-title">
                <span>▣</span>
                Histórico do caixa (vendas recentes)
            </div>

            <div class="table-wrap">

                <table class="pdv-table">

                    <thead>
                        <tr>
                            <th>Venda</th>
                            <th>Cliente</th>
                            <th>Vendedor</th>
                            <th>Data</th>
                            <th>Valor total</th>
                            <th>Ações de nota fiscal</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php if (empty($vendas)): ?>
                        <tr>
                            <td colspan="6">
                                <div class="empty">♡<br>Nenhuma venda registrada ainda.</div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($vendas as $v): ?>
                            <tr>
                                <td>#<?= (int) $v['id'] ?></td>
                                <td><?= htmlspecialchars($v['cliente_nome'] ?? 'Não informado') ?></td>
                                <td><?= htmlspecialchars($v['vendedor_nome'] ?? 'Não informado') ?></td>
                                <td><?= date('d/m/Y H:i', strtotime($v['data'])) ?></td>
                                <td><strong>R$ <?= number_format((float) $v['valor_total'], 2, ',', '.') ?></strong></td>
                                <td class="pdv-acoes">
                                    <?php if (empty($v['nota_id'])): ?>
                                        <a class="acao-btn" href="index.php?controller=venda&amp;action=emitirNota&amp;venda_id=<?= (int) $v['id'] ?>">Emitir NF</a>
                                    <?php else: ?>
                                        <span class="badge-estoque badge-ok">NF nº <?= htmlspecialchars($v['nota_numero']) ?></span>
                                        <a class="acao-btn acao-secundario" href="index.php?controller=venda&amp;action=verNota&amp;venda_id=<?= (int) $v['id'] ?>">Ver NF</a>
                                        <a class="acao-btn" href="index.php?controller=notafiscal&amp;action=pdf&amp;venda_id=<?= (int) $v['id'] ?>">PDF</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>

                </table>

            </div>

        </section>


        <div class="footer">
            Maquiagem que realça você ♡
        </div>

    </main>

</div>


<script>
(function () {
    const tabela = document.getElementById('tabela-itens');
    const msgForm = document.getElementById('msg-form');
    const visorTotal = document.getElementById('total-geral-display');
    const visorUnidades = document.getElementById('total-itens-count');

    const corpo = tabela.querySelector('tbody');
    const modelo = corpo.querySelector('tr').cloneNode(true);
    const todasVariacoes = Array.from(modelo.querySelectorAll('.select-variacao option[data-produto]'));

    function filtrarVariacoes(tr) {
        const produtoId = tr.querySelector('.select-produto').value;
        const select = tr.querySelector('.select-variacao');
        const opcoes = todasVariacoes.filter(function (o) {
            return o.dataset.produto === produtoId;
        });

        select.length = 1;
        opcoes.forEach(function (o) {
            select.appendChild(o.cloneNode(true));
        });
        select.options[0].textContent = produtoId && !opcoes.length ? 'Sem variação cadastrada' : '-- Variação --';
        select.selectedIndex = opcoes.length === 1 ? 1 : 0;
        tr.querySelector('.input-qtd').value = select.value !== '' ? 1 : 0;
    }

    function formatarReais(valor) {
        return 'R$ ' + valor.toFixed(2).replace('.', ',');
    }

   
    function recalcularTotais() {
        let totalGeral = 0;
        let totalUnidades = 0;
        let estoqueExcedido = false;

        tabela.querySelectorAll('tbody tr').forEach(function (tr) {
            const select = tr.querySelector('.select-variacao');
            const inputQtd = tr.querySelector('.input-qtd');
            const cellEstoque = tr.querySelector('.cell-estoque');
            const cellPreco = tr.querySelector('.cell-preco');
            const cellSubtotal = tr.querySelector('.cell-subtotal');

            const option = select.options[select.selectedIndex];
            const escolhido = select.value !== '';
            const preco = parseFloat(option.dataset.preco || '0') || 0;
            const estoque = parseInt(option.dataset.estoque || '0', 10) || 0;

            cellEstoque.textContent = escolhido ? estoque : '-';
            cellEstoque.className = 'badge-estoque cell-estoque ' + (escolhido && estoque > 0 ? 'badge-ok' : 'badge-empty');

            let qtd = parseInt(inputQtd.value, 10) || 0;
            if (qtd < 0) qtd = 0;

            const excedeu = escolhido && qtd > estoque;
            inputQtd.classList.toggle('pdv-qtd-erro', excedeu);
            if (excedeu) estoqueExcedido = true;

            cellPreco.textContent = escolhido ? formatarReais(preco) : '—';
            const subtotal = escolhido ? qtd * preco : 0;
            cellSubtotal.textContent = formatarReais(subtotal);

            if (escolhido && qtd > 0) {
                totalGeral += subtotal;
                totalUnidades += qtd;
            }
        });

        visorTotal.textContent = formatarReais(totalGeral);
        visorUnidades.textContent = totalUnidades + ' un.';
        return estoqueExcedido;
    }

    corpo.addEventListener('change', function (e) {
        const tr = e.target.closest('tr');
        if (e.target.classList.contains('select-produto')) {
            filtrarVariacoes(tr);
        } else if (e.target.classList.contains('select-variacao')) {
            const inputQtd = tr.querySelector('.input-qtd');
            if (e.target.value === '') {
                inputQtd.value = 0;
            } else if ((parseInt(inputQtd.value, 10) || 0) === 0) {
                inputQtd.value = 1;
            }
        }
        recalcularTotais();
    });

    corpo.addEventListener('input', recalcularTotais);

    document.getElementById('btn-mais-item').addEventListener('click', function () {
        const nova = modelo.cloneNode(true);
        corpo.appendChild(nova);
        filtrarVariacoes(nova);
        recalcularTotais();
    });

    document.getElementById('form-caixa').addEventListener('submit', function (e) {
        const estoqueExcedido = recalcularTotais();
        const temItem = Array.from(tabela.querySelectorAll('tbody tr')).some(function (tr) {
            const select = tr.querySelector('.select-variacao');
            const qtd = parseInt(tr.querySelector('.input-qtd').value, 10) || 0;
            return select.value !== '' && qtd > 0;
        });

        if (!temItem) {
            e.preventDefault();
            msgForm.textContent = 'Informe ao menos um item com quantidade maior que zero.';
            return;
        }
        if (estoqueExcedido) {
            e.preventDefault();
            msgForm.textContent = 'Há quantidade acima do estoque disponível. Ajuste as linhas em vermelho.';
            return;
        }
        msgForm.textContent = '';
    });

    corpo.querySelectorAll('tr').forEach(filtrarVariacoes);
    recalcularTotais();
})();
</script>

<script>
(function () {
    const input = document.getElementById('cliente_cpf');
    const msg = document.getElementById('msg-busca-cpf');

    function mostrar(texto, ok) {
        msg.textContent = texto;
        msg.className = 'pdv-msg ' + (ok ? 'pdv-msg-ok' : 'pdv-msg-erro');
    }

    document.getElementById('btn-buscar-cpf').addEventListener('click', async function () {
        const cpf = input.value.replace(/\D/g, '');

        if (cpf.length !== 11) {
            mostrar('Informe um CPF com 11 dígitos.', false);
            return;
        }

        mostrar('Buscando...', true);

        try {
            const resp = await fetch('index.php?controller=venda&action=buscarClientePorCpf&cpf=' + encodeURIComponent(cpf), {
                credentials: 'same-origin'
            });
            const dados = await resp.json();

            if (!dados.encontrado) {
                mostrar(dados.mensagem || 'Cliente não encontrado.', false);
                return;
            }

            document.getElementById('cliente_nome').value = dados.nome;
            mostrar('Cliente encontrado: ' + dados.nome, true);
        } catch (err) {
            mostrar('Erro ao buscar cliente.', false);
        }
    });
})();
</script>

</body>
</html>

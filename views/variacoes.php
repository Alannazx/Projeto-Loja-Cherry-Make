<?php

$nome      = $_SESSION['nome'] ?? 'Usuário';
$perfil    = $_SESSION['perfil'] ?? 'vendedor';
$ehAdmin   = $perfil === 'admin';
$produtos  = $produtos ?? [];
$produto   = $produto ?? null;
$variacoes = $variacoes ?? [];
$editar    = $editar ?? null;
$flash     = $flash ?? null;

if (!function_exists('vh')) {
    function vh($valor): string
    {
        return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
    }
}


$temPadraoSobrando = false;
if (count($variacoes) > 1) {
    foreach ($variacoes as $v) {
        if (trim((string) ($v['tamanho'] ?? '')) === '' && trim((string) ($v['cor'] ?? '')) === '') {
            $temPadraoSobrando = true;
        }
    }
}

$imagemAtual = $editar ? Variacao::imagemUrl((int) $editar['id']) : null;
$urlBase = 'index.php?controller=variacao&amp;action=index';
?>
<!doctype html>
<html lang="pt-br">

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" href="public/assets/img/cherry.png">

    <title>Variações | Cherry Make</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:wght@500;600&family=Poppins:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="public/assets/css/cherry.css">

    <link rel="stylesheet" href="public/assets/css/variacoes.css">

</head>

<body class="pg-vendas pg-variacoes">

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
                <small>Variações dos produtos</small>
            </div>

        </div>

        <div class="pill">
            Logado como <strong><?= vh($nome) ?></strong>
            (<?= vh($perfil) ?>)
            &bull; <a href="index.php?controller=auth&amp;action=logout">Sair</a>
        </div>

    </header>

    <main class="content">

        <section class="welcome">

            <div>
                <h2>Variações <span>&amp; SKU</span></h2>
                <p>Tons, cores e tamanhos de cada produto, com preço, estoque e imagem.</p>
                <div class="decoracao"></div>
            </div>

            <div class="logo-destaque">
                <img src="public/assets/img/cherrysemfundo.png" alt="Cherry Make">
            </div>

        </section>

        <nav class="pdv-links">
            <a class="btn btn-secundario" href="index.php?controller=produto&amp;action=index">Produtos</a>
            <?php if ($produto): ?>
                <a class="btn btn-secundario" href="<?= $urlBase ?>">Todos os produtos</a>
            <?php endif; ?>
            <a class="btn btn-secundario" href="index.php?controller=auth&amp;action=dashboard">Voltar ao dashboard</a>
        </nav>

        <?php if (!empty($flash)): ?>
            <div class="pdv-alerta <?= ($flash['tipo'] ?? '') === 'success' ? 'pdv-alerta-sucesso' : 'pdv-alerta-erro' ?>">
                <?= vh($flash['texto'] ?? '') ?>
            </div>
        <?php endif; ?>

        <?php if (!$ehAdmin): ?>
            <div class="pdv-alerta pdv-alerta-erro">
                Você pode consultar as variações, mas só administradores podem criar ou alterar.
            </div>
        <?php endif; ?>


<?php if (!$produto): ?>


        <section class="box">

            <div class="box-title">
                <span>🍒</span>
                Escolha o produto
            </div>

            <form method="get" action="index.php" class="var-escolha">
                <input type="hidden" name="controller" value="variacao">
                <input type="hidden" name="action" value="index">

                <div class="field">
                    <label for="produto_id">Produto</label>
                    <select id="produto_id" name="produto_id" required>
                        <option value="">-- Selecione o produto --</option>
                        <?php foreach ($produtos as $p): ?>
                            <option value="<?= (int) $p['id'] ?>"><?= vh($p['nome']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="btn btn-add">Abrir variações</button>
            </form>

            <h3 class="pdv-subtitulo">Todos os produtos</h3>

            <div class="table-wrap">
                <table class="pdv-table">
                    <thead>
                        <tr>
                            <th>Produto</th>
                            <th class="pdv-c" style="width:110px;">Variações</th>
                            <th class="pdv-c" style="width:110px;">Estoque</th>
                            <th style="width:140px;">Ação</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($produtos)): ?>
                        <tr>
                            <td colspan="4"><div class="empty">♡<br>Nenhum produto cadastrado ainda.</div></td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($produtos as $p): ?>
                            <tr>
                                <td>
                                    <strong><?= vh($p['nome']) ?></strong>
                                    <?php if ((int) $p['ativo'] !== 1): ?>
                                        <span class="badge-estoque badge-empty">inativo</span>
                                    <?php endif; ?>
                                </td>
                                <td class="pdv-c">
                                    <span class="badge-estoque <?= (int) $p['total_variacoes'] > 0 ? 'badge-ok' : 'badge-empty' ?>">
                                        <?= (int) $p['total_variacoes'] ?>
                                    </span>
                                </td>
                                <td class="pdv-c"><?= (int) $p['estoque_total'] ?> un.</td>
                                <td>
                                    <a class="acao-btn" href="<?= $urlBase ?>&amp;produto_id=<?= (int) $p['id'] ?>">Gerenciar</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </section>

<?php else: ?>


        <section class="box var-produto-atual">

            <form method="get" action="index.php" class="var-escolha">
                <input type="hidden" name="controller" value="variacao">
                <input type="hidden" name="action" value="index">

                <div class="field">
                    <label for="produto_id">Produto</label>
                    <select id="produto_id" name="produto_id" onchange="this.form.submit()">
                        <?php foreach ($produtos as $p): ?>
                            <option value="<?= (int) $p['id'] ?>" <?= (int) $p['id'] === (int) $produto['id'] ? 'selected' : '' ?>>
                                <?= vh($p['nome']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <noscript><button type="submit" class="btn btn-add">Abrir</button></noscript>
            </form>

        </section>

        <div class="var-layout">

            
            <?php if ($ehAdmin): ?>
            <section class="box">

                <div class="box-title">
                    <span>✎</span>
                    <?= $editar ? 'Editar variação #' . (int) $editar['id'] : 'Nova variação' ?>
                </div>

                <form method="post"
                      action="index.php?controller=variacao&amp;action=salvar"
                      enctype="multipart/form-data"
                      class="var-form"
                      id="form-variacao">

                    <input type="hidden" name="id" value="<?= $editar ? (int) $editar['id'] : 0 ?>">
                    <input type="hidden" name="produto_id" value="<?= (int) $produto['id'] ?>">

                    <div class="field">
                        <label for="sku">Código SKU (único)</label>
                        <input type="text" id="sku" name="sku" maxlength="50" required
                               placeholder="Ex.: BASE-T02"
                               value="<?= $editar ? vh($editar['sku']) : '' ?>">
                    </div>

                    <div class="var-duas-colunas">
                        <div class="field">
                            <label for="cor">Cor / tom</label>
                            <input type="text" id="cor" name="cor" maxlength="30"
                                   placeholder="Ex.: Tom 02 - Bege"
                                   value="<?= $editar ? vh($editar['cor'] ?? '') : '' ?>">
                        </div>

                        <div class="field">
                            <label for="tamanho">Tamanho</label>
                            <input type="text" id="tamanho" name="tamanho" maxlength="10"
                                   placeholder="Ex.: 30ml"
                                   value="<?= $editar ? vh($editar['tamanho'] ?? '') : '' ?>">
                        </div>
                    </div>

                    <div class="var-duas-colunas">
                        <div class="field">
                            <label for="preco">Preço (R$)</label>
                            <input type="text" id="preco" name="preco" required inputmode="decimal"
                                   placeholder="0,00"
                                   value="<?= $editar
                                       ? number_format((float) $editar['preco'], 2, ',', '.')
                                       : number_format((float) ($produto['preco'] ?? 0), 2, ',', '.') ?>">
                        </div>

                        <div class="field">
                            <label for="estoque">Estoque (unid.)</label>
                            <input type="number" id="estoque" name="estoque" min="0" step="1"
                                   value="<?= $editar ? (int) $editar['estoque_qtd'] : 0 ?>">
                        </div>
                    </div>

                    
                    <div class="var-imagem">
                        <span class="var-imagem-titulo">Imagem desta variação</span>

                        <div class="var-imagem-linha">
                            <div class="var-preview" id="var-preview">
                                <?php if ($imagemAtual): ?>
                                    <img src="<?= vh($imagemAtual) ?>" alt="Imagem atual">
                                <?php else: ?>
                                    <span class="var-preview-vazio">♡</span>
                                <?php endif; ?>
                            </div>

                            <div class="var-imagem-campos">
                                <input type="file" id="imagem" name="imagem"
                                       accept="image/jpeg,image/png,image/webp">
                                <small>JPG, PNG ou WEBP, até 3 MB.</small>

                                <?php if ($imagemAtual): ?>
                                    <label class="var-check">
                                        <input type="checkbox" name="remover_imagem" value="1">
                                        Remover a imagem atual
                                    </label>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="var-botoes">
                        <button type="submit" class="btn btn-add">
                            <?= $editar ? 'Salvar alterações' : 'Cadastrar variação' ?>
                        </button>
                        <?php if ($editar): ?>
                            <a class="btn btn-secundario" href="<?= $urlBase ?>&amp;produto_id=<?= (int) $produto['id'] ?>">Cancelar</a>
                        <?php endif; ?>
                    </div>

                </form>

            </section>
            <?php endif; ?>


            <section class="box">

                <div class="box-title">
                    <span>▣</span>
                    Variações de “<?= vh($produto['nome']) ?>”
                </div>

                <div class="table-wrap">
                    <table class="pdv-table">
                        <thead>
                            <tr>
                                <th style="width:76px;">Imagem</th>
                                <th>SKU</th>
                                <th>Cor / tom</th>
                                <th>Tamanho</th>
                                <th>Preço</th>
                                <th class="pdv-c" style="width:90px;">Estoque</th>
                                <?php if ($ehAdmin): ?><th style="width:170px;">Ações</th><?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($variacoes)): ?>
                            <tr>
                                <td colspan="<?= $ehAdmin ? 7 : 6 ?>">
                                    <div class="empty">♡<br>Nenhuma variação cadastrada para este produto.</div>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($variacoes as $v): ?>
                                <?php
                                    $img = Variacao::imagemUrl((int) $v['id']);
                                    $semTexto = trim((string) ($v['tamanho'] ?? '')) === '' && trim((string) ($v['cor'] ?? '')) === '';
                                    $qtd = (int) $v['estoque_qtd'];
                                ?>
                                <tr class="<?= $editar && (int) $editar['id'] === (int) $v['id'] ? 'var-linha-editando' : '' ?>">
                                    <td>
                                        <?php if ($img): ?>
                                            <img class="var-thumb" src="<?= vh($img) ?>" alt="<?= vh(Variacao::rotulo($v)) ?>">
                                        <?php else: ?>
                                            <span class="var-thumb var-thumb-vazio" title="Sem imagem">♡</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><strong class="var-sku"><?= vh($v['sku']) ?></strong></td>
                                    <td>
                                        <?php if ($semTexto): ?>
                                            <span class="var-padrao">Padrão (sem tom/cor)</span>
                                        <?php else: ?>
                                            <?= vh($v['cor'] ?? '') !== '' ? vh($v['cor']) : '—' ?>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= trim((string) ($v['tamanho'] ?? '')) !== '' ? vh($v['tamanho']) : '—' ?></td>
                                    <td>R$ <?= number_format((float) $v['preco'], 2, ',', '.') ?></td>
                                    <td class="pdv-c">
                                        <span class="badge-estoque <?= $qtd > 0 ? 'badge-ok' : 'badge-empty' ?>"><?= $qtd ?></span>
                                    </td>
                                    <?php if ($ehAdmin): ?>
                                    <td class="pdv-acoes">
                                        <a class="acao-btn acao-secundario"
                                           href="<?= $urlBase ?>&amp;produto_id=<?= (int) $produto['id'] ?>&amp;id=<?= (int) $v['id'] ?>">Editar</a>
                                        <a class="acao-btn"
                                           href="index.php?controller=variacao&amp;action=deletar&amp;produto_id=<?= (int) $produto['id'] ?>&amp;id=<?= (int) $v['id'] ?>"
                                           onclick="return confirm('Excluir esta variação?');">Excluir</a>
                                    </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?php if ($temPadraoSobrando && $ehAdmin): ?>
                    <p class="pdv-nota">
                        A variação “Padrão (sem tom/cor)” foi criada automaticamente. Se este produto
                        é vendido só nas opções acima, exclua a variação padrão.
                    </p>
                <?php endif; ?>

                <p class="pdv-nota">
                    No site, o cliente escolhe a variação e vê a imagem, o preço e o estoque dela.
                    O estoque do produto é a soma do estoque das variações.
                </p>

            </section>

        </div>

<?php endif; ?>

        <div class="footer">
            Maquiagem que realça você ♡
        </div>

    </main>

</div>

<script>
(function () {
   
    const campo = document.getElementById('imagem');
    const caixa = document.getElementById('var-preview');
    if (!campo || !caixa) return;

    campo.addEventListener('change', function () {
        const arquivo = campo.files && campo.files[0];
        if (!arquivo) return;

        if (arquivo.size > 3 * 1024 * 1024) {
            alert('A imagem é grande demais (máximo de 3 MB).');
            campo.value = '';
            return;
        }

        const leitor = new FileReader();
        leitor.onload = function (e) {
            caixa.innerHTML = '';
            const img = document.createElement('img');
            img.src = e.target.result;
            img.alt = 'Prévia da imagem';
            caixa.appendChild(img);
        };
        leitor.readAsDataURL(arquivo);
    });
})();
</script>

</body>

</html>

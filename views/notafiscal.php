<?php
$nome   = $_SESSION['nome'] ?? 'Usuário';
$perfil = $_SESSION['perfil'] ?? 'vendedor';
$notas  = $notas ?? [];
$flash  = $flash ?? null;
?>
<!doctype html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Notas Fiscais | Cherry Make</title>
    
<link
    rel="icon"
    href="<?= $baseUrl ?>/public/assets/img/cherry.png"
>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:wght@500;600&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="public/assets/css/cherry.css">
</head>

<body class="nfl-body pg-notafiscal">

<div class="nfl-container">

    <header class="nfl-topbar">
        <div>
            <h1>Cherry Make</h1>
            <small>Notas Fiscais de Venda</small>
        </div>
        <div class="nfl-pill">
            Logado como <strong><?= htmlspecialchars($nome) ?></strong> (<?= htmlspecialchars($perfil) ?>)
            &bull; <a href="index.php?controller=auth&amp;action=logout">Sair</a>
        </div>
    </header>

    <main class="nfl-content">

        <nav class="nfl-links">
            <a class="nfl-btn nfl-btn-secundario" href="index.php?controller=venda&amp;action=index">Voltar ao caixa</a>
            <a class="nfl-btn nfl-btn-secundario" href="index.php?controller=auth&amp;action=dashboard">Dashboard</a>
        </nav>

        <?php if (!empty($flash)): ?>
            <div class="pdv-alerta <?= ($flash['tipo'] ?? '') === 'success' ? 'pdv-alerta-sucesso' : 'pdv-alerta-erro' ?>">
                <?= htmlspecialchars($flash['texto'] ?? '') ?>
            </div>
        <?php endif; ?>

        <section class="nfl-box">
            <h2 class="nfl-titulo">Vendas finalizadas e notas fiscais</h2>

            <div class="nfl-tabela-wrap">
                <table class="nfl-tabela">
                    <thead>
                        <tr>
                            <th>Venda</th>
                            <th>Data</th>
                            <th>Cliente</th>
                            <th>Valor</th>
                            <th>Nota fiscal</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($notas)): ?>
                        <tr><td colspan="6" class="nfl-vazio">Nenhuma venda finalizada ainda.</td></tr>
                    <?php else: ?>
                        <?php foreach ($notas as $n): ?>
                            <tr>
                                <td>#<?= (int) $n['id'] ?></td>
                                <td><?= date('d/m/Y H:i', strtotime($n['data'])) ?></td>
                                <td><?= htmlspecialchars($n['cliente_nome'] ?? 'Não informado') ?></td>
                                <td><strong>R$ <?= number_format((float) $n['valor_total'], 2, ',', '.') ?></strong></td>
                                <td>
                                    <?php if (!empty($n['nota_id'])): ?>
                                        <span class="nfl-badge nfl-badge-ok">
                                            Nº <?= htmlspecialchars($n['nota_numero']) ?> &bull; Série <?= htmlspecialchars($n['nota_serie']) ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="nfl-badge nfl-badge-pendente">Sem nota</span>
                                    <?php endif; ?>
                                </td>
                                <td class="nfl-acoes">
                                    <?php if (empty($n['nota_id'])): ?>
                                        <a class="nfl-btn" href="index.php?controller=notafiscal&amp;action=emitir&amp;venda_id=<?= (int) $n['id'] ?>">Emitir</a>
                                    <?php else: ?>
                                        <a class="nfl-btn nfl-btn-secundario" href="index.php?controller=notafiscal&amp;action=ver&amp;venda_id=<?= (int) $n['id'] ?>">Ver</a>
                                        <a class="nfl-btn" href="index.php?controller=notafiscal&amp;action=pdf&amp;venda_id=<?= (int) $n['id'] ?>">Baixar PDF</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <div class="nfl-footer">Maquiagem que realça você &#9825;</div>

    </main>

</div>

</body>

</html>

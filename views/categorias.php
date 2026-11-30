<?php
$nome = $_SESSION['nome'] ?? 'Usuário';
$perfil = $_SESSION['perfil'] ?? 'adm';
$categorias = $categorias ?? [];
$editar = $editar ?? null;
$sucesso = $_GET['sucesso'] ?? '';
$erro = $_GET['erro'] ?? '';
?>

<!doctype html>

<html lang="pt-br">

<head>

    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <link
        rel="icon"
        href="/public/assets/img/cherry.png"
    >

    <title>Categorias | Cherry Make</title>

    <link rel="stylesheet" href="public/assets/css/cherry.css">

</head>

<body class="pg-categorias">

    <div class="header">

        <div class="header-inner">

            <div class="logo">

                <a
                    href="javascript:history.back()"
                    class="back-button"
                    title="Voltar"
                    aria-label="Voltar"
                >
                    ‹
                </a>

                <div class="logo-photo">

                    <img
                        src="public/assets/img/cherry2.png"
                        alt="Logo Cherry Make"
                    >

                </div>

                <h1>
                    Loja Cherry Make
                </h1>

                <span class="badge">
                    Categorias
                </span>

            </div>


            <div class="user">

                Olá,

                <strong>
                    <?= htmlspecialchars($nome) ?>
                </strong>

                <a
                    class="btn btn-ghost"
                    href="index.php?controller=auth&action=logout"
                >
                    Sair
                </a>

            </div>

        </div>

    </div>

    <?php if ($sucesso): ?>

        <div class="alert alert-success">
            ✓
            <?= htmlspecialchars($sucesso) ?>
        </div>

    <?php endif; ?>

    <?php if ($erro): ?>

        <div class="alert alert-error">

            ⚠

            <?= htmlspecialchars($erro) ?>

        </div>

    <?php endif; ?>

    <div class="grid">

        <div class="card">

            <h2>

                <?= $editar
                    ? 'Editar Categoria'
                    : 'Cadastrar Categoria'
                ?>

            </h2>


            <?php if ($editar): ?>

                <form
                    method="post"
                    action="index.php?controller=categoria&action=atualizar"
                >

                    <input
                        type="hidden"
                        name="id"
                        value="<?= (int)$editar['id'] ?>"
                    >


                    <div class="form-group">

                        <label>
                            ID da categoria
                        </label>

                        <input
                            class="input"
                            type="text"
                            value="<?= (int)$editar['id'] ?>"
                            disabled
                        >

                        <small class="muted">
                            O ID não pode ser alterado.
                        </small>

                    </div>


                    <div class="form-group">

                        <label>
                            Nome da categoria
                        </label>

                        <input
                            class="input"
                            type="text"
                            name="nome"
                            maxlength="100"
                            required
                            value="<?= htmlspecialchars(
                                $editar['nome']
                            ) ?>"
                        >

                    </div>


                    <div class="actions">

                        <button
                            class="btn"
                            type="submit"
                        >
                            Salvar alterações
                        </button>

                        <a
                            class="btn btn-ghost"
                            href="index.php?controller=categoria&action=index"
                        >
                            Cancelar
                        </a>

                    </div>

                </form>


            <?php else: ?>


                <form
                    method="post"
                    action="index.php?controller=categoria&action=salvar"
                >

                    <div class="form-group">

                        <label>
                            Nome da categoria
                        </label>

                        <input
                            class="input"
                            type="text"
                            name="nome"
                            maxlength="100"
                            required
                            placeholder="Ex: Batons"
                        >

                        <small class="muted">
                            A categoria será cadastrada como ativa.
                        </small>

                    </div>


                    <div class="actions">

                        <button
                            class="btn"
                            type="submit"
                        >
                            Cadastrar
                        </button>

                        <button
                            class="btn btn-ghost"
                            type="reset"
                        >
                            Limpar
                        </button>

                    </div>

                </form>

            <?php endif; ?>

        </div>

        <div class="card categories-card">

            <div class="categories-top">

                <h2>
                    Categorias cadastradas ♡
                </h2>

            </div>


            <?php

            $total = count($categorias);

            $ativas = 0;
            $inativas = 0;

            foreach ($categorias as $cat) {

                if ((int)$cat['ativo'] === 1) {
                    $ativas++;
                } else {
                    $inativas++;
                }

            }

            ?>

            <div class="summary">

                <div class="summary-item">

                    <small>
                        Total de categorias
                    </small>

                    <strong>
                        <?= $total ?>
                    </strong>

                </div>


                <div class="summary-item">

                    <small>
                        Ativas
                    </small>

                    <strong>
                        <?= $ativas ?>
                    </strong>

                </div>


                <div class="summary-item">

                    <small>
                        Inativas
                    </small>

                    <strong>
                        <?= $inativas ?>
                    </strong>

                </div>

            </div>


            <?php if (empty($categorias)): ?>

                <div class="empty">

                    Nenhuma categoria cadastrada.

                    <br><br>

                    Cadastre sua primeira categoria ao lado.

                </div>


            <?php else: ?>


                <div class="category-grid">

                    <?php foreach ($categorias as $c): ?>

                        <article class="category-item">


                            <div class="category-main">

                                <div class="category-head">

                                    <div>

                                        <div class="category-id">
                                            #<?= (int)$c['id'] ?>
                                        </div>


                                        <div class="category-name">

                                            <?= htmlspecialchars(
                                                $c['nome']
                                            ) ?>

                                        </div>

                                    </div>


                                    <?php if ((int)$c['ativo'] === 1): ?>

                                        <span class="status ok">
                                            Ativa
                                        </span>

                                    <?php else: ?>

                                        <span class="status off">
                                            Inativa
                                        </span>

                                    <?php endif; ?>

                                </div>

                            </div>

                            <div class="category-actions">

                                <a
                                    class="btn"
                                    href="index.php?controller=categoria&action=index&id=<?= (int)$c['id'] ?>"
                                >
                                    Editar
                                </a>

                                <?php if ((int)$c['ativo'] === 1): ?>

                                    <a
                                        class="btn btn-inativo"
                                        href="index.php?controller=categoria&action=toggle&id=<?= (int)$c['id'] ?>&ativo=0"
                                        onclick="return confirm('Deseja realmente inativar esta categoria?');"
                                    >
                                        Inativar
                                    </a>

                                <?php else: ?>

                                    <a
                                        class="btn btn-success"
                                        href="index.php?controller=categoria&action=toggle&id=<?= (int)$c['id'] ?>&ativo=1"
                                        onclick="return confirm('Deseja ativar esta categoria?');"
                                    >
                                        Ativar
                                    </a>

                                <?php endif; ?>
                                
                                <a
                                    class="btn btn-excluir"
                                    href="index.php?controller=categoria&action=excluir&id=<?= (int)$c['id'] ?>"
                                    onclick="return confirm('Deseja realmente excluir a categoria \"<?= htmlspecialchars($c['nome'], ENT_QUOTES, 'UTF-8') ?>\"? Esta ação não poderá ser desfeita.');"
                                >
                                    Excluir
                                </a>


                            </div>


                        </article>

                    <?php endforeach; ?>

                </div>


            <?php endif; ?>

        </div>

    </div>

</body>

</html>

<?php

$nome = $_SESSION['nome'] ?? 'Usuário';
$perfil = $_SESSION['perfil'] ?? 'vendedor';

$relatorios = $relatorios ?? [];
$admins = $admins ?? [];

$sucesso = isset($_GET['sucesso']);

$erro = $_GET['erro'] ?? '';

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <link
        rel="icon"
        href="/public/assets/img/cherry.png"
    >

    <title>Relatórios - Cherry Make</title>

    <link
        rel="preconnect"
        href="https://fonts.googleapis.com"
    >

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

</head>

<body class="pg-relatorios">

<div class="container">

    <header class="topbar">

        <div class="brand">

            <a
                href="javascript:history.back()"
                class="back-button"
                title="Voltar"
            >
                ‹
            </a>

            <div class="brand-logo">

                <img
                    src="/public/assets/img/cherry2.png"
                    alt="Cherry Make"
                >

            </div>

            <div>

                <h1>Cherry Make</h1>

                <small>
                    Maquiagem que realça você
                </small>

            </div>

        </div>

        <div class="login-info">

            Logado como

            <strong>
                <?php echo htmlspecialchars($nome); ?>
            </strong>

            (<?php echo htmlspecialchars($perfil); ?>)

            <a
                href="index.php?controller=auth&action=logout"
            >
                Sair
            </a>

        </div>

    </header>



    <main class="content">

        <section class="intro">

            <div>

                <h2>
                    Central de
                    <span>Relatórios</span>
                </h2>

                <p>
                    Registre as informações importantes do seu dia de trabalho.
                </p>

            </div>

            <div class="report-icon">
                ✎
            </div>

        </section>



        <?php if ($sucesso): ?>

            <div class="alert alert-success">
                ✓ Relatório registrado com sucesso!
            </div>

        <?php endif; ?>


        <?php if (!empty($erro)): ?>

            <div class="alert alert-error">
                ⚠
                <?php echo htmlspecialchars($erro); ?>
            </div>

        <?php endif; ?>



        <section class="editor">

            <div class="editor-side">

                <h3>
                    Novo relatório
                </h3>

                <p>
                    Escreva abaixo as informações que deseja registrar.
                    Você pode descrever acontecimentos, observações,
                    atividades realizadas ou outras informações importantes.
                </p>

                <div class="mini-info">

                    <strong>
                        Registros
                    </strong>

                    <span>
                        Os relatórios ficam armazenados no banco de dados.
                    </span>

                </div>

                <div class="mini-info">

                    <strong>
                        Data
                    </strong>

                    <span>
                        Informe a data correspondente ao relatório.
                    </span>

                </div>

            </div>


            <div class="form-area">

                <form
                    method="POST"
                    action="index.php?controller=relatorio&action=store"
                >

                    <div class="form-grid">


                        <div class="field">

                            <label for="usuario_id">
                                Nome do vendedor
                            </label>

                            <select
                                id="usuario_id"
                                name="usuario_id"
                                required
                            >

                                <option value="">
                                    Selecione o vendedor
                                </option>

                                <?php foreach ($admins as $admin): ?>

                                    <option
                                        value="<?php echo (int)$admin['id']; ?>"
                                    >

                                        <?php
                                        echo htmlspecialchars(
                                            $admin['nome']
                                        );
                                        ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>



                        <div class="field">

                            <label for="data">
                                Data do relatório
                            </label>

                            <input
                                type="date"
                                id="data"
                                name="data"
                                value="<?php echo date('Y-m-d'); ?>"
                                required
                            >

                        </div>

                    </div>



                    <div class="field">

                        <label for="relatorio">
                            Relatório
                        </label>

                        <textarea
                            id="relatorio"
                            name="relatorio"
                            placeholder="Digite aqui o relatório..."
                            required
                        ></textarea>

                    </div>


                    <div class="button-area">

                        <button
                            type="submit"
                            class="btn-save"
                        >
                            ✓ Salvar relatório
                        </button>

                    </div>

                </form>

            </div>

        </section>



        <section class="historico">

            <div class="section-title">

                <h3>
                    Relatórios registrados
                </h3>

                <span class="contador">
                    <?php echo count($relatorios); ?>
                    registros
                </span>

            </div>


            <div class="reports">

                <?php if (empty($relatorios)): ?>

                    <div class="empty">

                        ✎

                        <br><br>

                        Nenhum relatório registrado ainda.

                    </div>

                <?php else: ?>

                    <?php foreach ($relatorios as $registro): ?>

                        <article class="report-card">

                            <div class="report-header">

                                <div class="report-author">

                                    <?php
                                    echo htmlspecialchars(
                                        $registro['usuario_nome']
                                        ?? 'Usuário'
                                    );
                                    ?>

                                </div>

                                <div class="report-date">

                                    <?php
                                    echo date(
                                        'd/m/Y',
                                        strtotime(
                                            $registro['data']
                                        )
                                    );
                                    ?>

                                </div>

                            </div>


                            <div class="report-text">

                                <?php
                                echo htmlspecialchars(
                                    $registro['relatorio']
                                );
                                ?>

                            </div>


                            <div class="report-footer">

                                <span class="report-time">

                                    Registrado às

                                    <?php
                                    echo !empty($registro['created_at'])
                                        ? date(
                                            'H:i',
                                            strtotime(
                                                $registro['created_at']
                                            )
                                        )
                                        : '--:--';
                                    ?>

                                </span>


                                <?php if (!empty($registro['id'])): ?>

                                    <div class="report-actions">

                                        <a
                                            href="index.php?controller=relatorio&action=exportarPdf&id=<?php echo (int)$registro['id']; ?>"
                                            class="btn-pdf"
                                            title="Salvar este relatório em PDF"
                                        >
                                            📄 Salvar em PDF
                                        </a>

                                        <a
                                            href="index.php?controller=relatorio&action=exportarExcel&id=<?php echo (int)$registro['id']; ?>"
                                            class="btn-excel"
                                            title="Salvar este relatório em Excel"
                                        >
                                            📊 Salvar em Excel
                                        </a>

                                        <form
                                            method="POST"
                                            action="index.php?controller=relatorio&action=delete"
                                            onsubmit="return confirm('Deseja excluir este relatório?');"
                                        >

                                            <input
                                                type="hidden"
                                                name="id"
                                                value="<?php echo (int)$registro['id']; ?>"
                                            >

                                            <button
                                                type="submit"
                                                class="delete"
                                            >
                                                Excluir
                                            </button>

                                        </form>

                                    </div>

                                <?php endif; ?>

                            </div>

                        </article>

                    <?php endforeach; ?>

                <?php endif; ?>

            </div>

        </section>


        <div class="footer">
            Maquiagem que realça você ♡
        </div>

    </main>

</div>

</body>

</html>

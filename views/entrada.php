<?php

$nome = $_SESSION['nome'] ?? 'Usuário';
$perfil = $_SESSION['perfil'] ?? 'vendedor';

?>

<!doctype html>
<html lang="pt-br">

<head>

<meta charset="utf-8">

<link
    rel="icon"
    href="/public/assets/img/cherry.png"
>

<title>Entrada de Mercadorias | Cherry Make</title>

<link rel="stylesheet" href="public/assets/css/cherry.css">

</head>


<body class="pg-entrada">

    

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
                    src="/public/assets/img/cherry2.png"
                    alt="Logo Cherry Make"
                >

            </div>


            <h1>
                Loja Cherry Make
            </h1>


            <span class="badge">
                Entradas
            </span>


        </div>



        <div class="user">

            <span>
                Olá,
                <strong>
                    <?= htmlspecialchars($nome) ?>
                </strong>
            </span>


            <a
                class="btn btn-ghost"
                href="index.php?controller=auth&action=logout"
            >
                Sair
            </a>

        </div>


    </div>

</div>




<div class="container">



    <div class="card">


        <h2>

            <?= $editar
                ? 'Editar Entrada'
                : 'Cadastrar Entrada'
            ?>

        </h2>


        <form
            method="post"
            action="index.php?controller=entrada&action=salvar"
        >


            <input
                type="hidden"
                name="id"
                value="<?= $editar
                    ? (int)$editar['id']
                    : 0
                ?>"
            >
 

            <div class="form-group">

                <label for="fornecedor">
                    Fornecedor
                </label>


                <select
                    class="input"
                    id="fornecedor"
                    name="fornecedor"
                    required
                >

                    <option value="">
                        Selecione um fornecedor...
                    </option>


                    <?php if (!empty($fornecedores)): ?>


                        <?php foreach ($fornecedores as $fornecedor): ?>


                            <option
                                value="<?= (int)$fornecedor['id_fornecedor'] ?>"
                                <?= (
                                    $editar &&
                                    (int)($editar['fornecedor'] ?? 0)
                                    === (int)$fornecedor['id_fornecedor']
                                )
                                    ? 'selected'
                                    : ''
                                ?>
                            >

                                <?= htmlspecialchars(
                                    $fornecedor['nome']
                                ) ?>

                            </option>


                        <?php endforeach; ?>


                    <?php endif; ?>


                </select>


                <?php if (empty($fornecedores)): ?>

                    <small class="muted">

                        Nenhum fornecedor cadastrado.
                        Cadastre um fornecedor primeiro.

                    </small>

                <?php else: ?>

                    <small class="muted">

                        Selecione um fornecedor cadastrado no sistema.

                    </small>

                <?php endif; ?>


            </div>




            <div class="form-group">

                <label for="mercadoria">
                    Mercadoria
                </label>


                <input
                    class="input"
                    type="text"
                    id="mercadoria"
                    name="mercadoria"
                    required
                    maxlength="255"
                    placeholder="Ex.: Gloss, batom, base líquida..."
                    value="<?= $editar
                        ? htmlspecialchars(
                            $editar['mercadoria'] ?? ''
                        )
                        : ''
                    ?>"
                >


                <small class="muted">

                    Informe qual mercadoria entrou no estoque.

                </small>


            </div>




            <div class="form-group">

                <label for="data">
                    Data da entrada
                </label>


                <input
                    class="input"
                    id="data"
                    type="date"
                    name="data"
                    required
                    value="<?= $editar
                        ? htmlspecialchars(
                            $editar['data'] ?? ''
                        )
                        : date('Y-m-d')
                    ?>"
                >

            </div>




            <div class="actions">


                <button
                    class="btn"
                    type="submit"
                    <?= empty($fornecedores)
                        ? 'disabled'
                        : ''
                    ?>
                >

                    <?= $editar
                        ? 'Atualizar'
                        : 'Cadastrar'
                    ?>

                </button>


                <a
                    class="btn btn-ghost"
                    href="index.php?controller=entrada&action=index"
                >
                    Limpar
                </a>


            </div>


        </form>


    </div>



    <div class="card">


        <div class="lista-top">


            <h2>
                Entradas de Mercadorias ♡
            </h2>


            <div class="total">

                <small>
                    Total de entradas
                </small>


                <strong>
                    <?= count($entradas) ?>
                </strong>

            </div>


        </div>



        <?php if (empty($entradas)): ?>


            <div class="empty">


                <div class="empty-icon">
                    ♡
                </div>


                <strong>
                    Nenhuma entrada cadastrada
                </strong>


                <span>
                    Cadastre uma entrada de mercadoria ao lado.
                </span>


            </div>


        <?php else: ?>


            <div class="table-wrapper">


                <table>


                    <thead>

                        <tr>

                            <th>
                                ID
                            </th>

                            <th>
                                Fornecedor
                            </th>

                            <th>
                                Mercadoria
                            </th>

                            <th>
                                Data
                            </th>

                            <th>
                                Ações
                            </th>

                        </tr>

                    </thead>


                    <tbody>


                        <?php foreach ($entradas as $entrada): ?>


                            <tr>



                                <td class="id">

                                    #<?= (int)$entrada['id'] ?>

                                </td>



                                <td class="fornecedor">

                                    <?= htmlspecialchars(
                                        $entrada['fornecedor_nome'] ?? '-'
                                    ) ?>

                                </td>



                                <td class="mercadoria">

                                    <?= htmlspecialchars(
                                        $entrada['mercadoria'] ?? '-'
                                    ) ?>

                                </td>


                               

                                <td class="data">

                                    <?php

                                    $dataEntrada =
                                        $entrada['data'] ?? '';

                                    if (!empty($dataEntrada)) {

                                        echo htmlspecialchars(
                                            date(
                                                'd/m/Y',
                                                strtotime(
                                                    $dataEntrada
                                                )
                                            )
                                        );

                                    } else {

                                        echo '-';

                                    }

                                    ?>

                                </td>



                                <td>

                                    <div class="acoes">


                                        <a
                                            class="btn"
                                            href="index.php?controller=entrada&action=index&id=<?= (int)$entrada['id'] ?>"
                                        >
                                            Editar
                                        </a>


                                        <a
                                            class="btn btn-danger"
                                            href="index.php?controller=entrada&action=remover&id=<?= (int)$entrada['id'] ?>"
                                            onclick="return confirm('Tem certeza que deseja excluir esta entrada?');"
                                        >
                                            Excluir
                                        </a>


                                    </div>

                                </td>


                            </tr>


                        <?php endforeach; ?>


                    </tbody>


                </table>


            </div>


        <?php endif; ?>


    </div>


</div>


</body>

</html>

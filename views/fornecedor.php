<?php

$nome = $_SESSION['nome'] ?? 'Usuário';
$perfil = $_SESSION['perfil'] ?? 'vendedor';

$fornecedores = $fornecedores ?? [];

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Fornecedores - Cherry Make</title>

    <link
        rel="icon"
        href="/public/assets/img/cherry.png"
    >

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:opsz,wght@6..96,500;6..96,600&family=Poppins:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="public/assets/css/cherry.css">

</head>


<body class="pg-fornecedor">


<header>

    <div class="logo-area">

        <a
            href="javascript:history.back()"
            class="btn-voltar-header"
            title="Voltar"
            aria-label="Voltar para a página anterior"
        >
            ‹
        </a>

        <img
            src="/public/assets/img/cherry2.png"
            alt="Cherry Make"
        >

        <h1>
            Cherry Make
        </h1>

    </div>


    <div class="usuario">

        <div class="usuario-info">

            <strong>
                <?= htmlspecialchars($nome) ?>
            </strong>

            <span>
                <?= htmlspecialchars($perfil) ?>
            </span>

        </div>


        <a
            class="btn-sair"
            href="index.php?controller=auth&action=logout"
        >
            Sair
        </a>

    </div>

</header>


<main class="container">


    <div class="topo-pagina">


        <div class="titulo">


            <div class="titulo-texto">

                <h2>
                    Fornecedores
                </h2>

                <p>
                    Cadastre e gerencie os fornecedores de matéria-prima da loja.
                </p>

            </div>

        </div>

    </div>



    <?php if (isset($_GET['sucesso'])): ?>

        <div class="mensagem sucesso">

            Fornecedor cadastrado com sucesso!

        </div>

    <?php endif; ?>



    <?php if (isset($_GET['excluido'])): ?>

        <div class="mensagem sucesso">

            Fornecedor excluído com sucesso!

        </div>

    <?php endif; ?>



    <?php if (isset($_GET['erro'])): ?>

        <div class="mensagem erro">

            <?php if ($_GET['erro'] === 'preencha'): ?>

                Preencha todos os campos para cadastrar o fornecedor.

            <?php else: ?>

                Não foi possível realizar a operação.

            <?php endif; ?>

        </div>

    <?php endif; ?>



    <section class="card-form">

        <h3>
            Novo fornecedor
        </h3>


        <form
            action="index.php?controller=fornecedor&action=store"
            method="POST"
        >


            <div class="form-grid">



                <div class="campo">

                    <label for="nome">
                        Nome do fornecedor
                    </label>

                    <input
                        type="text"
                        id="nome"
                        name="nome"
                        placeholder="Digite o nome"
                        required
                    >

                </div>



                <div class="campo">

                    <label for="cnpj">
                        CNPJ
                    </label>

                    <input
                        type="text"
                        id="cnpj"
                        name="cnpj"
                        placeholder="00.000.000/0000-00"
                        maxlength="18"
                        required
                    >

                </div>


                <!-- TELEFONE -->

                <div class="campo">

                    <label for="telefone">
                        Telefone
                    </label>

                    <input
                        type="text"
                        id="telefone"
                        name="telefone"
                        placeholder="(00) 00000-0000"
                        maxlength="15"
                        required
                    >

                </div>



                <div class="campo">

                    <label for="email">
                        E-mail
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="fornecedor@email.com"
                        required
                    >

                </div>



                <div class="campo full">

                    <label for="endereco">
                        Endereço
                    </label>

                    <input
                        type="text"
                        id="endereco"
                        name="endereco"
                        placeholder="Rua, número, bairro, cidade..."
                        required
                    >

                </div>



                <div class="campo full">

                    <label for="item_fornecido">
                        Item fornecido
                    </label>

                    <input
                        type="text"
                        id="item_fornecido"
                        name="item_fornecido"
                        placeholder="Ex.: batons, embalagens, pigmentos..."
                        required
                    >

                </div>


            </div>


            <div class="acoes-form">


                <button
                    type="reset"
                    class="btn-limpar"
                >
                    Limpar
                </button>


                <button
                    type="submit"
                    class="btn-cadastrar"
                >
                    + Cadastrar fornecedor
                </button>


            </div>


        </form>

    </section>



    <section class="card-lista">


        <div class="cabecalho-lista">

            <h3>
                Fornecedores cadastrados
            </h3>


            <span class="contador">

                <?= count($fornecedores) ?>

                fornecedor(es)

            </span>

        </div>


        <?php if (!empty($fornecedores)): ?>


            <div class="tabela-container">

                <table>


                    <thead>

                        <tr>

                            <th>
                                ID
                            </th>

                            <th>
                                Nome
                            </th>

                            <th>
                                CNPJ
                            </th>

                            <th>
                                Telefone
                            </th>

                            <th>
                                E-mail
                            </th>

                            <th>
                                Endereço
                            </th>

                            <th>
                                Item fornecido
                            </th>

                            <th>
                                Ação
                            </th>

                        </tr>

                    </thead>


                    <tbody>


                        <?php foreach ($fornecedores as $fornecedor): ?>


                            <tr>



                                <td>

                                    <span class="id-fornecedor">

                                        #<?= htmlspecialchars(
                                            $fornecedor['id_fornecedor']
                                        ) ?>

                                    </span>

                                </td>



                                <td>

                                    <span class="nome-fornecedor">

                                        <?= htmlspecialchars(
                                            $fornecedor['nome']
                                        ) ?>

                                    </span>

                                </td>



                                <td>

                                    <?= htmlspecialchars(
                                        $fornecedor['cnpj']
                                    ) ?>

                                </td>



                                <td>

                                    <?= htmlspecialchars(
                                        $fornecedor['telefone']
                                    ) ?>

                                </td>



                                <td>

                                    <?= htmlspecialchars(
                                        $fornecedor['email']
                                    ) ?>

                                </td>



                                <td>

                                    <?= htmlspecialchars(
                                        $fornecedor['endereco']
                                    ) ?>

                                </td>



                                <td>

                                    <span class="item">

                                        <?= htmlspecialchars(
                                            $fornecedor['item_fornecido']
                                        ) ?>

                                    </span>

                                </td>



                                <td>

                                    <form
                                        action="index.php?controller=fornecedor&action=delete"
                                        method="POST"
                                        onsubmit="return confirmarExclusao();"
                                    >


                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= htmlspecialchars(
                                                $fornecedor['id_fornecedor']
                                            ) ?>"
                                        >


                                        <button
                                            type="submit"
                                            class="btn-excluir"
                                        >
                                            Excluir
                                        </button>


                                    </form>

                                </td>


                            </tr>


                        <?php endforeach; ?>


                    </tbody>


                </table>

            </div>


        <?php else: ?>


            <div class="sem-registros">

                <strong>
                    Nenhum fornecedor cadastrado
                </strong>

                Cadastre o primeiro fornecedor usando o formulário acima.

            </div>


        <?php endif; ?>


    </section>


</main>


<script>



    const campoCnpj = document.getElementById('cnpj');


    campoCnpj.addEventListener('input', function () {

        let valor = this.value.replace(/\D/g, '');

        valor = valor.substring(0, 14);


        if (valor.length > 12) {

            valor = valor.replace(
                /^(\d{2})(\d{3})(\d{3})(\d{4})(\d{2}).*/,
                '$1.$2.$3/$4-$5'
            );

        }

        else if (valor.length > 8) {

            valor = valor.replace(
                /^(\d{2})(\d{3})(\d{3})(\d{1,4}).*/,
                '$1.$2.$3/$4'
            );

        }

        else if (valor.length > 5) {

            valor = valor.replace(
                /^(\d{2})(\d{3})(\d{1,3}).*/,
                '$1.$2.$3'
            );

        }

        else if (valor.length > 2) {

            valor = valor.replace(
                /^(\d{2})(\d{1,3}).*/,
                '$1.$2'
            );

        }


        this.value = valor;

    });



    const campoTelefone = document.getElementById('telefone');


    campoTelefone.addEventListener('input', function () {

        let valor = this.value.replace(/\D/g, '');

        valor = valor.substring(0, 11);


        if (valor.length > 10) {

            valor = valor.replace(
                /^(\d{2})(\d{5})(\d{4}).*/,
                '($1) $2-$3'
            );

        }

        else if (valor.length > 6) {

            valor = valor.replace(
                /^(\d{2})(\d{4})(\d{0,4}).*/,
                '($1) $2-$3'
            );

        }

        else if (valor.length > 2) {

            valor = valor.replace(
                /^(\d{2})(\d{0,5}).*/,
                '($1) $2'
            );

        }


        this.value = valor;

    });



    function confirmarExclusao() {

        return confirm(
            'Tem certeza que deseja excluir este fornecedor?'
        );

    }

</script>


</body>

</html>

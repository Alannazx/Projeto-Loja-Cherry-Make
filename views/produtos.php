<?php

function imagemProdutoUrl(int $produtoId): string
{
    $baseFs = __DIR__ . "/../public/uploads/produtos/";
    $baseUrl = "public/uploads/produtos/";

    foreach (['jpg','png','webp'] as $ext) {
        if (file_exists($baseFs . $produtoId . '.' . $ext)) {
            return $baseUrl . $produtoId . '.' . $ext;
        }
    }

    return "public/assets/img/cherry.png";
}


function estoqueProduto(array $produto): int
{
    if (array_key_exists('estoque', $produto)) {
        return max(0, (int)$produto['estoque']);
    }

    if (array_key_exists('quantidade_estoque', $produto)) {
        return max(0, (int)$produto['quantidade_estoque']);
    }

    if (array_key_exists('quantidade', $produto)) {
        return max(0, (int)$produto['quantidade']);
    }

    return 0;
}


function precoProduto(array $produto): float
{
    return max(0, (float)($produto['preco'] ?? 0));
}
?>

<!doctype html>
<html lang="pt-br">

<head>

<meta charset="utf-8">

<link rel="icon" href="/public/assets/img/cherry.png">

<title>Produtos | Cherry Make</title>

<link rel="stylesheet" href="public/assets/css/cherry.css">

</head>


<body class="pg-produtos">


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


            <h1>Loja Cherry Make</h1>

            <span class="badge">
                Produtos
            </span>

        </div>


        <div class="user">

            Olá,

            <strong>
                <?= htmlspecialchars($_SESSION['nome'] ?? 'Usuário') ?>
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



<div class="grid">



    <div class="card">

        <h2 class="bodoni-moda-uniquifier">

            <?= $editar
                ? "Editar Produto #".(int)$editar['id']
                : "Cadastrar Produto"
            ?>

        </h2>


        <form
            method="post"
            action="index.php?controller=produto&action=salvar"
            enctype="multipart/form-data"
        >


            <input
                type="hidden"
                name="id"
                value="<?= $editar ? (int)$editar['id'] : 0 ?>"
            >



            <div class="form-group">

                <label>
                    Categoria
                </label>


                <select
                    class="input"
                    name="categoria_id"
                    required
                >

                    <option value="">
                        Selecione...
                    </option>


                    <?php foreach ($categorias as $c): ?>

                        <option
                            value="<?= (int)$c['id'] ?>"
                            <?= $editar && (int)$editar['categoria_id'] === (int)$c['id']
                                ? 'selected'
                                : ''
                            ?>
                        >

                            <?= htmlspecialchars($c['nome']) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>





            <div class="form-group">

                <label>
                    Nome
                </label>


                <input
                    class="input"
                    type="text"
                    name="nome"
                    required
                    value="<?= $editar
                        ? htmlspecialchars($editar['nome'])
                        : ''
                    ?>"
                >

            </div>




            <div class="form-group">

                <label>
                    Marca
                </label>


                <input
                    class="input"
                    type="text"
                    name="marca"
                    required
                    value="<?= $editar
                        ? htmlspecialchars($editar['marca'] ?? '')
                        : ''
                    ?>"
                >

            </div>




            <div class="form-group">

                <label>
                    Descrição (opcional)
                </label>


                <textarea
                    class="input"
                    name="descricao"
                    rows="4"
                ><?= $editar
                    ? htmlspecialchars($editar['descricao'] ?? '')
                    : ''
                ?></textarea>

            </div>




            <div class="form-group">

                <label>
                    Imagem do produto
                </label>


                <input
                    class="input"
                    type="file"
                    name="imagem"
                    accept="image/png, image/jpeg, image/webp"
                >


                <small class="muted">
                    Formatos: JPG, PNG e WEBP (até 2MB)
                </small>

            </div>




            <div class="form-group">

                <label>
                    Estoque
                </label>


                <input
                    class="input estoque-input"
                    type="number"
                    name="estoque"
                    min="0"
                    step="1"
                    required
                    value="<?= $editar
                        ? estoqueProduto($editar)
                        : ''
                    ?>"
                    placeholder="Ex: 25"
                >

            </div>




            <div class="form-group">

                <label>
                    Preço
                </label>


                <input
                    class="input"
                    type="number"
                    name="preco"
                    min="0"
                    step="0.01"
                    required
                    value="<?= $editar
                        ? htmlspecialchars(
                            number_format(
                                precoProduto($editar),
                                2,
                                '.',
                                ''
                            )
                        )
                        : ''
                    ?>"
                    placeholder="Ex: 29.90"
                >


                <small class="muted">
                    Informe o preço do produto em reais.
                </small>

            </div>



            <div class="actions">

                <button
                    class="btn"
                    type="submit"
                >
                    Salvar
                </button>


                <a
                    class="btn btn-ghost"
                    href="index.php?controller=produto&action=index"
                >
                    Limpar
                </a>

            </div>


        </form>

    </div>



    <div class="card products-card">


        <div class="products-top">

            <h2 class="bodoni-moda-uniquifier">
                Lista de Produtos ♡
            </h2>


            <div class="catalog-tools">

                <input
                    id="buscarProduto"
                    class="search-box"
                    type="text"
                    placeholder="Buscar produto..."
                    autocomplete="off"
                >


                <button
                    id="filtrarProduto"
                    class="btn btn-ghost"
                    type="button"
                >
                    Filtrar
                </button>

            </div>

        </div>




        <div class="summary">

            <div class="summary-item">

                <small>
                    Total de produtos
                </small>


                <strong>
                    <?= count($produtos) ?>
                </strong>

            </div>



            <div class="summary-item">

                <small>
                    Estoque total
                </small>


                <strong>

                    <?php

                    $estoqueTotal = 0;

                    foreach ($produtos as $produtoResumo) {

                        $estoqueTotal += estoqueProduto($produtoResumo);

                    }

                    echo $estoqueTotal;

                    ?>

                </strong>

            </div>

        </div>



        <div class="product-grid">


            <?php foreach ($produtos as $p): ?>


                <article
                    class="product-item"
                    data-search="<?= htmlspecialchars(

                        strtolower(

                            (string)$p['id'] . ' ' .
                            (string)($p['sku'] ?? '') . ' ' .
                            (string)$p['nome'] . ' ' .
                            (string)$p['marca'] . ' ' .
                            (string)$p['categoria_nome']

                        ),

                        ENT_QUOTES,
                        'UTF-8'

                    ) ?>"
                >


                    <div class="product-main">


                        <div class="product-head">



                            <img
                                class="product-image"
                                src="<?= imagemProdutoUrl((int)$p['id']) ?>"
                                alt="Produto"
                            >


                            <div class="product-info">



                                <div class="product-id">

                                    #<?= (int)$p['id'] ?>

                                </div>




                                <div class="product-name">

                                    <?= htmlspecialchars($p['nome']) ?>

                                </div>




                                <div class="product-brand">

                                    <?= htmlspecialchars($p['marca']) ?>

                                </div>




                                <?php if (!empty($p['sku'])): ?>

                                    <span class="sku-tag">

                                        SKU:

                                        <strong>
                                            <?= htmlspecialchars($p['sku']) ?>
                                        </strong>

                                    </span>

                                <?php endif; ?>




                                <span class="category-tag">

                                    <?= htmlspecialchars($p['categoria_nome']) ?>

                                </span>


                            </div>


                        </div>



                        <div class="product-meta">


                            <div>

                                <span class="stock-label">
                                    Estoque
                                </span>


                                <span class="stock-value">

                                    <?= estoqueProduto($p) ?>

                                </span>


                                <span class="stock-label">
                                    unid.
                                </span>

                            </div>



                            <div>

                                <span class="stock-label">
                                    Preço
                                </span>


                                <span class="price-value">

                                    R$
                                    <?= number_format(
                                        precoProduto($p),
                                        2,
                                        ',',
                                        '.'
                                    ) ?>

                                </span>

                            </div>



                            <div>

                                <?= ((int)$p['ativo'] === 1)

                                    ? '<span class="tag ok">Ativo</span>'

                                    : '<span class="tag off">Inativo</span>'

                                ?>

                            </div>


                        </div>


                    </div>



                    <div class="acoes">


                        <a
                            class="btn"
                            href="index.php?controller=produto&action=index&id=<?= (int)$p['id'] ?>"
                        >
                            Editar
                        </a>



                        <?php if ((int)$p['ativo'] === 1): ?>


                            <a
                                class="btn btn-inativo"
                                href="index.php?controller=produto&action=toggle&id=<?= (int)$p['id'] ?>&ativo=0"
                            >
                                Inativar
                            </a>


                        <?php else: ?>


                            <a
                                class="btn btn-success"
                                href="index.php?controller=produto&action=toggle&id=<?= (int)$p['id'] ?>&ativo=1"
                            >
                                Ativar
                            </a>


                        <?php endif; ?>



                        <a
                            class="btn btn-danger"
                            href="index.php?controller=produto&action=remover&id=<?= (int)$p['id'] ?>"
                            onclick="return confirm('Tem certeza que deseja excluir este produto?');"
                        >
                            Excluir
                        </a>


                    </div>


                </article>


            <?php endforeach; ?>


        </div>


    </div>


</div>



<script>

document.addEventListener('DOMContentLoaded', function () {


    const campo =
        document.getElementById('buscarProduto');


    const botao =
        document.getElementById('filtrarProduto');


    const cards =
        Array.from(
            document.querySelectorAll('.product-item')
        );



    function normalizar(texto) {

        return texto

            .toLowerCase()

            .normalize('NFD')

            .replace(/[\u0300-\u036f]/g, '');

    }



    function buscarProdutos() {

        const termo =
            normalizar(
                campo.value.trim()
            );


        cards.forEach(function (card) {


            const conteudo =
                normalizar(
                    card.dataset.search || ''
                );


            card.style.display =
                termo === '' ||
                conteudo.includes(termo)

                    ? ''

                    : 'none';

        });

    }



    campo.addEventListener(
        'input',
        buscarProdutos
    );


    botao.addEventListener(
        'click',
        buscarProdutos
    );


    campo.addEventListener(
        'keydown',
        function (evento) {

            if (evento.key === 'Enter') {

                evento.preventDefault();

                buscarProdutos();

            }

        }
    );


});

</script>


</body>
</html>

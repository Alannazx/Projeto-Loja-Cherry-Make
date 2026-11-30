<?php

$nome = $_SESSION['nome'] ?? 'Cliente';

$produtos = $produtos ?? [];
$categorias = $categorias ?? [];

$imagensProdutos = [
    'Base Matte Líquida - Skins' => 'public/assets/img/baseliquida.png',
    'Paleta de Sombras - Cherry Blossom' => 'public/assets/img/paleta.png',
    'Pó Translúcido Matte - Cloud Touch' => 'public/assets/img/po.png',
    'Corretivo líquido - Flawless' => 'public/assets/img/corretivo.png',
    'Máscara de Cílios - Lash Drama' => 'public/assets/img/rimel.png',
    'Batom Matte - Ruby Flame' => 'public/assets/img/batomred.png',
    'Esponja de Maquiagem - Red Blend' => 'public/assets/img/esponjinha.png',
    'Blush - Pinky Cheeks' => 'public/assets/img/blush.png',
    'Iluminador Prateado - Metalic Cherry' => 'public/assets/img/iluminador.png',
    'Gel de Sobrancelha - Beaty Brows' => 'public/assets/img/gelsobrancelha.png',
    'Gloss - Cherry Glow' => 'public/assets/img/gloss10.png',
    'Lápis de olho - Berry Eye' => 'public/assets/img/lapis.png',
    'Spray Fixador de Maquiagem - Super Fix' => 'public/assets/img/sprayfix.png',
    'Cílios Postiços - Dream Lashes' => 'public/assets/img/cilios.png',
    'Kit Pincéis - Beauty Brushes' => 'public/assets/img/kitpinceis.png',
    'Hidratante Labial - Lip Kiss' => 'public/assets/img/hidratantelabial.png',
    'Paleta 3 em 1 - Berry Dreams' => 'public/assets/img/paleta2.png',
    'Necessaire - Beauty Case' => 'public/assets/img/bolsa.png',
    'Blush - Rosé Kiss' => 'public/assets/img/bliquido.png',
    'Batom Líquido - Ruby' => 'public/assets/img/batons.png',
    'Curvex - Lash Curl' => 'public/assets/img/curvex.png',
    'Delineador - Eye Crush' => 'public/assets/img/delineador.png',
    'Espelho - Beauty Mirror' => 'public/assets/img/espelho.png',
    'Faixa de cabelo - Sweet Band' => 'public/assets/img/faixa.png',
    'Primer  - Velvet Blur' => 'public/assets/img/primercreme.png',
    'Gloss Rosa - Candy Gloss' => 'public/assets/img/grosa.png',
    'Sérum Primer Hidratante  - Glass Skin' => 'public/assets/img/serum.png',
    'Gloss Vermelho - Love Potion' => 'public/assets/img/gpotion.png',
    'Cherry Mystery Box' => 'public/assets/img/cherrybox.png',
    'Cola de Cílios - Super Glue' => 'public/assets/img/cola.png',
];

$imagensProdutosNormalizadas = [];
foreach ($imagensProdutos as $nome => $caminho) {
    $chave = mb_strtolower(preg_replace('/\s+/', ' ', trim($nome)), 'UTF-8');
    $imagensProdutosNormalizadas[$chave] = $caminho;
}


$precosProdutos = [
    'Paleta de Sombras - Cherry Blossom' => '69,90',
    'Pó Translúcido Matte - Cloud Touch' => '29,90',
    'Lápis de olho - Berry Eye' => '9,90',
    'Máscara de Cílios - Lash Drama' => '29,90',
    'Base Matte Líquida - Skins' => '59,90',
    'Spray Fixador de Maquiagem - Super Fix' => '39,90',
    'Batom Matte - Ruby Flame' => '25,90',
    'Blush - Pinky Cheeks' => '19,90',
    'Corretivo líquido - Flawless' => '29,90',
    'Gloss - Cherry Glow' => '39,90',
    'Sérum Primer Hidratante - Glass Skin' => '39,90',
    'Gloss Rosa - Candy Gloss' => '25.00',
    'Esponja de Maquiagem - Red Blend' => '9,90',
    'Gel de Sobrancelha - Beaty Brows' => '9,90',
    'Iluminador Prateado - Metalic Cherry' => '19,90',
    'Kit Pincéis - Beauty Brushes' => '49,90',
    'Necessaire - Beauty Case' => '49,90',
    'Faixa de cabelo - Sweet Band' => '9,90',
    'Hidratante Labial - Lip Kiss' => '15,90',
    'Cílios Postiços - Dream Lashes' => '9,90',
    'Cherry Mystery Box' => '59,90',
];


$heroImagens = [
    'public/assets/img/carrossel10.png',
    'public/assets/img/carrossel2.png',
    'public/assets/img/carrossel333.png',
];

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cherry Make | Site Oficial</title>

    <link rel="icon" href="public/assets/img/cherry.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Allura&family=Bodoni+Moda:opsz,wght@6..96,400;6..96,500;6..96,600;6..96,700&family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="public/assets/css/cherry.css">

    <link rel="stylesheet" href="public/assets/css/site_variacoes.css">

    <link rel="stylesheet" href="public/assets/css/popup_promocao.css">

    <script>
        window.imagensProdutosSite = <?php echo json_encode($imagensProdutos, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>;
    </script>
</head>

<body class="pg-site">


    <div class="top-strip">
        ♥ FRETE GRÁTIS PARA TODO O BRASIL EM COMPRAS ACIMA DE R$169,00 ♥
    </div>



    <header class="header">

        <div class="site-brand-group">
            <a href="index.php?controller=site&action=index" class="logo" aria-label="Cherry Make - Início">
                <img src="public/assets/img/cherry3.png" alt="Cherry Make">
                <div class="logo-text">Cherry<span>Make♡</span></div>
            </a>
        </div>

        <form class="header-search" onsubmit="event.preventDefault(); filtrarProdutos();">
            <input id="siteSearch" type="search" placeholder="O que você está procurando?" aria-label="Pesquisar produtos">
            <button type="submit" aria-label="Pesquisar">
                <svg class="search-icon" viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="10.8" cy="10.8" r="6.3"></circle>
                    <path d="M15.6 15.6L21 21"></path>
                </svg>
            </button>
        </form>

        <div class="header-actions">
            <?php $clienteSiteNome = $_SESSION['cliente_site_nome'] ?? null; ?>
            <?php if ($clienteSiteNome): ?>
            <div class="cliente-sessao">
                <span class="cliente-sessao__ola">Olá, <?= htmlspecialchars(explode(' ', trim($clienteSiteNome))[0], ENT_QUOTES, 'UTF-8') ?></span>
                <a class="cliente-sessao__sair" href="index.php?controller=cliente&action=logout">Sair</a>
            </div>
            <?php else: ?>
            <a class="header-action login" href="index.php?controller=cliente&action=login" title="Entrar">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="12" cy="8" r="3.2"></circle>
                    <path d="M5.5 20c.7-3.5 2.9-5.2 6.5-5.2s5.8 1.7 6.5 5.2"></path>
                </svg>
                <span>Login</span>
            </a>
            <?php endif; ?>

            <a class="header-action cart" href="views/carrinho.php" title="Carrinho" aria-label="Carrinho">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M4 5h2l1.6 9.2a2 2 0 0 0 2 1.7h7.8a2 2 0 0 0 1.9-1.4L21 8H7"></path>
                    <circle cx="10" cy="19" r="1.3"></circle>
                    <circle cx="18" cy="19" r="1.3"></circle>
                </svg>
                <span class="cart-badge" id="cartBadge">0</span>
            </a>
        </div>

    </header>

    <?php
$renderCard = function (array $produto) use ($imagensProdutosNormalizadas, $precosProdutos): void {
    $id = (int)($produto['id'] ?? 0);
    $nomeProduto = $produto['nome'] ?? 'Produto';
    $estoqueProduto = (int)($produto['estoque'] ?? 0);
    $categoriaIdProduto = (int)($produto['categoria_id'] ?? $produto['id_categoria'] ?? 0);
    $categoriaNomeProduto = $produto['categoria_nome'] ?? $produto['categoria'] ?? '';
    $chave = mb_strtolower(preg_replace('/\s+/', ' ', trim((string)$nomeProduto)), 'UTF-8');
    $imagemProduto = !empty($produto['imagem'])
        ? $produto['imagem']
        : ($imagensProdutosNormalizadas[$chave] ?? 'public/assets/img/cherry.png');
    $precoProduto = $produto['preco'] ?? ($precosProdutos[$nomeProduto] ?? null);
    $temOpcoes = (int)($produto['total_variacoes'] ?? 0) > 1;
    $js = fn($v) => htmlspecialchars(json_encode($v, JSON_UNESCAPED_UNICODE), ENT_QUOTES);
?>
        <article class="product-card"
                 data-category-id="<?= $categoriaIdProduto ?>"
                 data-category-name="<?= htmlspecialchars(mb_strtolower((string)$categoriaNomeProduto, 'UTF-8')) ?>"
                 onclick="abrirProduto(<?= $id ?>)" title="Ver detalhes do produto">
            <div class="product-image">
                <?php if ($estoqueProduto <= 0): ?>
                    <span class="badge badge--off">Esgotado</span>
                <?php elseif ($estoqueProduto <= 5): ?>
                    <span class="badge">Últimas unidades</span>
                <?php endif; ?>
                <img src="<?= htmlspecialchars($imagemProduto) ?>"
                     alt="<?= htmlspecialchars($nomeProduto) ?>" loading="lazy">
                <?php if ($temOpcoes && $estoqueProduto > 0): ?>
                <button type="button" class="buy" onclick="event.stopPropagation(); abrirProduto(<?= $id ?>)">
                    ESCOLHER OPÇÃO
                </button>
                <?php else: ?>
                <button type="button" class="buy"
                    onclick="event.stopPropagation(); adicionarCarrinho(<?= $js($nomeProduto) ?>, <?= $js((string)($precoProduto ?? '0,00')) ?>, <?= $js('/lojacosmeticos_alalet/' . $imagemProduto) ?>, <?= $estoqueProduto ?>)"
                    <?= $estoqueProduto <= 0 ? 'disabled' : '' ?>>
                    <?= $estoqueProduto <= 0 ? 'SEM ESTOQUE' : '+ ADICIONAR À SACOLA' ?>
                </button>
                <?php endif; ?>
            </div>
            <div class="product-name"><?= htmlspecialchars($nomeProduto) ?></div>
            <?php if ($temOpcoes): ?>
                <div class="product-options-tag"><?= (int)$produto['total_variacoes'] ?> opções</div>
            <?php endif; ?>
            <?php if ($precoProduto !== null && $precoProduto !== ''): ?>
                <div class="price">R$ <?= htmlspecialchars((string)$precoProduto) ?></div>
            <?php endif; ?>
        </article>
<?php }; ?>

    <main>

        <nav class="categories-bar" aria-label="Categorias de produtos">
            <a class="category-item" href="#produtos" onclick="mostrarTodos(event)">Todos</a>
            <?php foreach ($categorias as $categoria): ?>
                <?php
                    $categoriaId = (int)($categoria['id'] ?? 0);
                    $categoriaNome = $categoria['nome'] ?? $categoria['descricao'] ?? 'Categoria';
                ?>
                <a class="category-item" href="#produtos"
                   data-category-id="<?= $categoriaId ?>"
                   onclick="filtrarCategoria(event, <?= $categoriaId ?>, <?= htmlspecialchars(json_encode((string)$categoriaNome, JSON_UNESCAPED_UNICODE), ENT_QUOTES) ?>)">
                    <?= htmlspecialchars((string)$categoriaNome) ?>
                </a>
            <?php endforeach; ?>
        </nav>

        
        <section class="hero" id="inicio">
            <div class="hero-slider" id="heroSlider">
                <?php foreach ($heroImagens as $i => $imagem): ?>
                    <div class="hero-slide <?= $i === 0 ? 'active' : '' ?>">
                        
                     <img src="<?= htmlspecialchars($imagem) ?>" alt="Banner Cherry Make <?= $i + 1 ?>">
                        
                    </div>
                <?php endforeach; ?>
                <button class="hero-arrow hero-prev" type="button" aria-label="Imagem anterior">‹</button>
                <button class="hero-arrow hero-next" type="button" aria-label="Próxima imagem">›</button>
                <div class="hero-controls" aria-label="Navegação do carrossel">
                    <?php foreach ($heroImagens as $i => $imagem): ?>
                        <button type="button" class="hero-dot <?= $i === 0 ? 'active' : '' ?>" data-slide="<?= $i ?>" aria-label="Ir para imagem <?= $i + 1 ?>"></button>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

       
        <section class="benefits">
            <?php foreach ([
                ['✈', 'Frete grátis', 'acima de R$169 para todo o Brasil'],
                ['☺', 'Até 6x', 'no cartão de crédito'],
                ['♡', 'Embalagem fofa', 'feita com todo carinho'],
                ['✔', 'Compra segura', 'seus dados protegidos'],
            ] as [$icone, $titulo, $texto]): ?>
                <div class="benefit">
                    <div class="benefit-icon"><?= $icone ?></div>
                    <div><strong><?= $titulo ?></strong><span><?= $texto ?></span></div>
                </div>
            <?php endforeach; ?>
        </section>

        
        <?php if (!empty($categorias)): ?>
        <section class="block">
            <div class="section-head">
                <h2 class="section-title">Compre por categoria</h2>
            </div>
            <div class="cat-tiles">
                <?php foreach ($categorias as $categoria): ?>
                    <?php
                        $categoriaId = (int)($categoria['id'] ?? 0);
                        $categoriaNome = $categoria['nome'] ?? $categoria['descricao'] ?? 'Categoria';
                    ?>
                    <a class="cat-tile" href="#produtos"
                       onclick="filtrarCategoria(event, <?= $categoriaId ?>, <?= htmlspecialchars(json_encode((string)$categoriaNome, JSON_UNESCAPED_UNICODE), ENT_QUOTES) ?>)">
                        <span class="cat-tile__heart">♥</span>
                        <span class="cat-tile__name"><?= htmlspecialchars((string)$categoriaNome) ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>

        
        <?php $destaques = array_slice($produtos, 0, 10); ?>
        <?php if ($destaques): ?>
        <section class="block block--soft">
            <div class="section-head">
                <div>
                    <h2 class="section-title">Queridinhos Cherry <span class="script">♥</span></h2>
                    <p class="section-sub">Os favoritos da vitrine, direto para a sua sacola.</p>
                </div>
                <div class="rail-nav">
                    <button type="button" aria-label="Anterior" onclick="document.getElementById('rail').scrollBy({left:-480,behavior:'smooth'})">‹</button>
                    <button type="button" aria-label="Próximo" onclick="document.getElementById('rail').scrollBy({left:480,behavior:'smooth'})">›</button>
                </div>
            </div>
            <div class="rail" id="rail">
                <?php foreach ($destaques as $produto) { $renderCard($produto); } ?>
            </div>
        </section>
        <?php endif; ?>

       
        <section class="block" id="produtos">
            <div class="section-head">
                <h2 class="section-title">Todos os produtos</h2>
            </div>
            <div class="product-grid">
                <?php if (empty($produtos)): ?>
                    <p class="empty-state">Nenhum produto disponível no momento.</p>
                <?php else: ?>
                    <?php foreach ($produtos as $produto) { $renderCard($produto); } ?>
                <?php endif; ?>
            </div>
        </section>

    </main>



    <div
        class="product-modal"
        id="productModal"
        onclick="fecharProduto(event)"
    >

        <div class="product-modal-box" onclick="event.stopPropagation()">

            <button
                type="button"
                class="product-modal-close"
                onclick="fecharProduto()"
                aria-label="Fechar"
            >×</button>

            <div class="product-modal-image">
                <img id="modalImagem" src="" alt="">
            </div>

            <div class="product-modal-content">

                <div class="product-modal-category" id="modalCategoria"></div>

                <h2 id="modalNome">Produto</h2>

                <div class="product-modal-brand" id="modalMarca"></div>

                <div class="product-modal-price" id="modalPreco"></div>

                <div class="product-modal-options" id="modalOpcoes" hidden>
                    <div class="product-modal-options-title" id="modalOpcoesTitulo">Escolha uma opção</div>
                    <div class="product-modal-chips" id="modalChips"></div>
                </div>

                <div class="product-modal-description" id="modalDescricao">
                    Carregando informações...
                </div>

                <div class="product-modal-stock" id="modalEstoque"></div>

                <button
                    type="button"
                    class="product-modal-buy"
                    id="modalComprar"
                >COMPRAR</button>

            </div>

        </div>

    </div>


    <section class="newsletter">

        <div>

            <h3>
                ENTRE PARA O UNIVERSO CHERRY ♥
            </h3>

            <p>
                Receba novidades, lançamentos e ofertas especiais.
            </p>

        </div>


        <form
            class="news-form"
            onsubmit="event.preventDefault(); alert('♥ Cadastro realizado com sucesso!');"
        >

            <input
                type="email"
                placeholder="Seu melhor e-mail"
                required
            >

            <button type="submit">
                CADASTRAR
            </button>

        </form>

    </section>



    <footer class="footer">

        <div class="footer-grid">


            <div>

                <div class="footer-brand">
                    Cherry <span>Make♡</span>
                </div>

                <p style="margin-top:8px">

                    Maquiagem que realça você.<br>
                    Produtos de qualidade para todos<br>
                    os momentos da sua vida.

                </p>

                <div class="social">

                    <span>◎</span>
                    <span>f</span>
                    <span>◉</span>

                </div>

            </div>


            <div>

                <h4>
                    INSTITUCIONAL
                </h4>

                <a href="#">
                    Política de privacidade
                </a>
                <br>

                <a href="#">
                    Trocas e devoluções
                </a>
                <br>

                <a href="#">
                    Perguntas frequentes
                </a>
                <br>

                <a href="#">
                    Fale conosco
                </a>

            </div>


            <div>

                <h4>
                    AJUDA
                </h4>

                <a href="#">
                    Como comprar
                </a>
                <br>

                <a href="#">
                    Formas de pagamento
                </a>
                <br>

                <a href="#">
                    Prazos de entrega
                </a>
                <br>

                <a href="#">
                    Rastreamento de pedido
                </a>

            </div>


            <div>

                <h4>
                    ATENDIMENTO
                </h4>

                <p>
                    ☎ (21) 54321-9876
                </p>

                <p>
                    ✉ atendimento@cherrymake.com.br
                </p>

                <p>
                    ◉ Seg. à Sex. 9h às 17h
                </p>

            </div>


            <div>

                <h4>
                    FORMAS DE PAGAMENTO
                </h4>

                <p style="font-size:16px;letter-spacing:3px">
                    CARTÃO ◉Crédito ◉Débito
                </p>

                <p style="font-size:16px;letter-spacing:3px">
                    PIX ▦
                </p>

            </div>


        </div>


        <div class="copyright">

            © 2026 Cherry Make. Todos os direitos reservados.

        </div>

    </footer>



    <script>


        function filtrarProdutos(){
            const termo=(document.getElementById('siteSearch')?.value||'').trim().toLowerCase();
            document.querySelectorAll('#produtos .product-card').forEach(function(card){
                const nome=(card.querySelector('.product-name')?.textContent||'').toLowerCase();
                const categoria=(card.dataset.categoryName||'').toLowerCase();
                card.style.display=(!termo||nome.includes(termo)||categoria.includes(termo))?'':'none';
            });
            document.querySelectorAll('.category-item').forEach(function(item){ item.classList.remove('active'); });
            document.getElementById('produtos')?.scrollIntoView({behavior:'smooth',block:'start'});
        }

        function mostrarTodos(evento){
            if (evento) evento.preventDefault();
            document.querySelectorAll('.category-item').forEach(function(i){ i.classList.remove('active'); });
            document.querySelectorAll('#produtos .product-card').forEach(function(c){ c.style.display=''; });
            document.getElementById('produtos')?.scrollIntoView({behavior:'smooth',block:'start'});
        }

        function filtrarCategoria(evento, categoriaId, categoriaNome){
            if (evento) evento.preventDefault();
            const termo = String(categoriaNome || '').toLowerCase();
            document.querySelectorAll('.category-item').forEach(function(item){
                item.classList.toggle('active', Number(item.dataset.categoryId) === Number(categoriaId));
            });
            document.querySelectorAll('#produtos .product-card').forEach(function(card){
                const id = Number(card.dataset.categoryId || 0);
                const nome = (card.dataset.categoryName || '').toLowerCase();
                card.style.display = (id === Number(categoriaId) || (!id && nome === termo)) ? '' : 'none';
            });
            document.getElementById('produtos')?.scrollIntoView({behavior:'smooth',block:'start'});
        }


        function obterCarrinho() {

            try {

                return JSON.parse(
                    localStorage.getItem('carrinho')
                ) || [];

            } catch (erro) {

                console.error(
                    'Erro ao carregar o carrinho:',
                    erro
                );

                return [];

            }

        }



        function adicionarCarrinho(
            nomeProduto,
            precoProduto,
            imagemProduto,
            estoqueProduto = 0,
            extra = {}
        ) {

            let carrinho = obterCarrinho();

            const produtoExistente = carrinho.find(
                function (produto) {
                    return produto.nome === nomeProduto;
                }
            );

            if (Number(estoqueProduto) <= 0) {
                mostrarMensagemCarrinho('Este produto está sem estoque.');
                return;
            }

            if (produtoExistente) {

                const quantidadeAtual =
                    Number(produtoExistente.quantidade) || 0;

                if (quantidadeAtual >= Number(estoqueProduto)) {
                    mostrarMensagemCarrinho(
                        'Estoque máximo disponível: ' +
                        estoqueProduto + ' unidade(s).'
                    );
                    return;
                }

                produtoExistente.quantidade++;
                produtoExistente.estoque = Number(estoqueProduto);

            } else {

                carrinho.push(Object.assign({
                    nome: nomeProduto,
                    preco: precoProduto,
                    imagem: imagemProduto,
                    estoque: Number(estoqueProduto),
                    quantidade: 1
                }, extra));

            }

            localStorage.setItem(
                'carrinho',
                JSON.stringify(carrinho)
            );

            atualizarBadgeCarrinho();

            mostrarMensagemCarrinho(nomeProduto);

        }



        async function abrirProduto(id) {

            if (!id) return;

            const modal = document.getElementById('productModal');
            const nome = document.getElementById('modalNome');
            const categoria = document.getElementById('modalCategoria');
            const marca = document.getElementById('modalMarca');
            const descricao = document.getElementById('modalDescricao');
            const estoque = document.getElementById('modalEstoque');
            const imagem = document.getElementById('modalImagem');
            const comprar = document.getElementById('modalComprar');
            const precoEl = document.getElementById('modalPreco');
            const opcoesBox = document.getElementById('modalOpcoes');
            const chipsBox = document.getElementById('modalChips');

            modal.classList.add('active');
            precoEl.textContent = '';
            opcoesBox.hidden = true;
            chipsBox.innerHTML = '';

            nome.textContent = 'Carregando...';
            categoria.textContent = '';
            marca.textContent = '';
            descricao.textContent = 'Buscando informações do produto...';
            estoque.textContent = '';
            imagem.removeAttribute('src');
            comprar.disabled = true;

            try {

                const resposta = await fetch(
                    'index.php?controller=site&action=produto&id=' +
                    encodeURIComponent(id)
                );

                const dados = await resposta.json();

                if (!resposta.ok || !dados.sucesso) {
                    throw new Error(
                        dados.mensagem || 'Não foi possível carregar o produto.'
                    );
                }

                const produto = dados.produto;

                nome.textContent = produto.nome || 'Produto';
                categoria.textContent =
                    produto.categoria_nome || '';

                marca.textContent = produto.marca
                    ? 'Marca: ' + produto.marca
                    : '';

                descricao.textContent = produto.descricao
                    || 'Este produto não possui uma descrição cadastrada.';

                const variacoes = Array.isArray(dados.variacoes) ? dados.variacoes : [];
                const comOpcoes = variacoes.length > 1;
                const unica = variacoes.length === 1 ? variacoes[0] : null;

                const nomeImagemNormalizado = (produto.nome || '').trim().replace(/\s+/g, ' ').toLocaleLowerCase('pt-BR');
                const mapaImagens = window.imagensProdutosSite || {};
                const chaveImagem = Object.keys(mapaImagens).find(
                    nome => nome.trim().replace(/\s+/g, ' ').toLocaleLowerCase('pt-BR') === nomeImagemNormalizado
                );
                const imagemMapeada = chaveImagem ? mapaImagens[chaveImagem] : 'public/assets/img/cherry.png';
                const montarCaminho = caminho => /^(https?:\/\/|\/|public\/)/.test(caminho)
                    ? caminho
                    : 'public/assets/img/' + caminho;
                const imagemProduto = montarCaminho(produto.imagem || imagemMapeada);
                const urlImagem = v => (v && v.imagem) ? montarCaminho(v.imagem) : imagemProduto;

                imagem.alt = produto.nome || 'Produto';

                
                function mostrar(v) {
                    const qtd = v ? (Number(v.estoque) || 0) : (Number(produto.estoque) || 0);
                    const preco = v ? v.preco : (produto.preco ?? '0,00');
                    const precoTexto = v ? v.preco_texto : String(preco).replace('.', ',');

                    imagem.src = urlImagem(v);
                    precoEl.textContent = 'R$ ' + precoTexto;
                    estoque.textContent = qtd > 0
                        ? 'Em estoque: ' + qtd + ' unidade(s)'
                        : (v ? 'Opção sem estoque' : 'Produto sem estoque');

                    comprar.disabled = qtd <= 0;
                    comprar.textContent = qtd > 0 ? 'COMPRAR' : 'SEM ESTOQUE';
                    comprar.onclick = function () {
                        const rotulo = v && v.rotulo ? ' — ' + v.rotulo : '';
                        adicionarCarrinho(
                            (produto.nome || 'Produto') + rotulo,
                            preco,
                            urlImagem(v).startsWith('public/') ? '/lojacosmeticos_alalet/' + urlImagem(v) : urlImagem(v),
                            qtd,
                            v ? { variacao_id: v.id, produto_id: produto.id, sku: v.sku } : { produto_id: produto.id }
                        );
                    };
                }

                if (comOpcoes) {
                    opcoesBox.hidden = false;
                    imagem.src = imagemProduto;
                    precoEl.textContent = '';
                    estoque.textContent = 'Escolha uma opção para ver o estoque';
                    comprar.disabled = true;
                    comprar.textContent = 'ESCOLHA UMA OPÇÃO';
                    comprar.onclick = null;

                    variacoes.forEach(function (v) {
                        const chip = document.createElement('button');
                        chip.type = 'button';
                        chip.className = 'product-chip' + (Number(v.estoque) > 0 ? '' : ' esgotado');
                        chip.textContent = v.rotulo || 'Padrão';
                        chip.title = Number(v.estoque) > 0 ? '' : 'Sem estoque';
                        chip.disabled = Number(v.estoque) <= 0;
                        chip.addEventListener('click', function () {
                            chipsBox.querySelectorAll('.product-chip').forEach(c => c.classList.remove('ativo'));
                            chip.classList.add('ativo');
                            mostrar(v);
                        });
                        chipsBox.appendChild(chip);
                    });
                } else {
                    mostrar(unica);
                }

            } catch (erro) {

                console.error('Erro ao carregar produto:', erro);

                nome.textContent = 'Erro';
                descricao.textContent =
                    'Não foi possível carregar as informações deste produto.';
                estoque.textContent = '';
                comprar.disabled = true;

            }

        }


        function fecharProduto(evento) {

            if (
                evento &&
                evento.target &&
                evento.target.id !== 'productModal'
            ) {
                return;
            }

            const modal =
                document.getElementById('productModal');

            if (modal) {
                modal.classList.remove('active');
            }

        }

        document.addEventListener(
            'keydown',
            function (evento) {

                if (evento.key === 'Escape') {
                    fecharProduto();
                }

            }
        );


        

        function atualizarBadgeCarrinho() {

            const carrinho = obterCarrinho();

            let quantidadeTotal = 0;


            carrinho.forEach(
                function (produto) {

                    quantidadeTotal += Number(
                        produto.quantidade
                    ) || 0;

                }
            );


            const badge = document.getElementById(
                'cartBadge'
            );


            if (badge) {

                badge.textContent = quantidadeTotal;

            }

        }



        function mostrarMensagemCarrinho(nomeProduto) {

            
            const mensagemAntiga = document.querySelector(
                '.cart-message'
            );

            if (mensagemAntiga) {

                mensagemAntiga.remove();

            }


            const mensagem = document.createElement(
                'div'
            );

            mensagem.className = 'cart-message';


            mensagem.innerHTML =
                '♥ <strong>' +
                nomeProduto +
                '</strong> foi adicionado ao carrinho!';


            mensagem.style.position = 'fixed';
            mensagem.style.right = '25px';
            mensagem.style.bottom = '25px';
            mensagem.style.zIndex = '9999';
            mensagem.style.background = '#a9002c';
            mensagem.style.color = '#fff';
            mensagem.style.padding = '14px 20px';
            mensagem.style.borderRadius = '10px';
            mensagem.style.fontSize = '12px';
            mensagem.style.boxShadow =
                '0 8px 25px rgba(80,0,20,.25)';
            mensagem.style.maxWidth = '320px';


            document.body.appendChild(
                mensagem
            );


            setTimeout(
                function () {

                    mensagem.style.opacity = '0';
                    mensagem.style.transition = '.3s';

                    setTimeout(
                        function () {

                            mensagem.remove();

                        },
                        300
                    );

                },
                2200
            );

        }



        document.addEventListener(
            'DOMContentLoaded',
            function () {


               

                atualizarBadgeCarrinho();



                const slides =
                    document.querySelectorAll(
                        '.hero-slide'
                    );

                const dots =
                    document.querySelectorAll(
                        '.hero-dot'
                    );

                const prevButton =
                    document.querySelector(
                        '.hero-prev'
                    );

                const nextButton =
                    document.querySelector(
                        '.hero-next'
                    );


                if (!slides.length) {

                    return;

                }


                let slideAtual = 0;

                let intervalo;



                function mostrarSlide(indice) {

                    slideAtual =
                        (indice + slides.length)
                        % slides.length;


                    slides.forEach(
                        function (slide, i) {

                            slide.classList.toggle(
                                'active',
                                i === slideAtual
                            );

                        }
                    );


                    dots.forEach(
                        function (dot, i) {

                            dot.classList.toggle(
                                'active',
                                i === slideAtual
                            );

                        }
                    );

                }



                function iniciarCarrossel() {

                    clearInterval(intervalo);


                    intervalo = setInterval(
                        function () {

                            mostrarSlide(
                                slideAtual + 1
                            );

                        },
                        8000
                    );

                }


                

                if (nextButton) {

                    nextButton.addEventListener(
                        'click',
                        function () {

                            mostrarSlide(
                                slideAtual + 1
                            );

                            iniciarCarrossel();

                        }
                    );

                }



                if (prevButton) {

                    prevButton.addEventListener(
                        'click',
                        function () {

                            mostrarSlide(
                                slideAtual - 1
                            );

                            iniciarCarrossel();

                        }
                    );

                }


                
                dots.forEach(
                    function (dot) {

                        dot.addEventListener(
                            'click',
                            function () {

                                mostrarSlide(
                                    Number(
                                        dot.dataset.slide
                                    )
                                );

                                iniciarCarrossel();

                            }
                        );

                    }
                );


                
                mostrarSlide(0);

                iniciarCarrossel();

            }
        );


    </script>


    <?php require __DIR__ . '/popup_promocao.php'; ?>

</body>

</html>

<?php
$nome = $_SESSION['nome'] ?? 'Usuário';
$perfil = $_SESSION['perfil'] ?? 'vendedor';
?>

<!doctype html>
<html lang="pt-br">

<head>

<meta charset="utf-8">

<link rel="icon" href="public/assets/img/cherry.png">

<title>Dashboard | Cherry Make</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:ital,opsz,wght@0,6..96,400..900;1,6..96,400..900&family=Poppins:wght@300;400;500;600;700&family=Allura&display=swap" rel="stylesheet">

<link rel="stylesheet" href="public/assets/css/cherry.css">

</head>


<body class="pg-dashboard">


<div class="container">

    

<div class="topbar">


    <div class="brand">

        <a href="javascript:history.back()" class="back-button" title="Voltar">
            ‹
        </a>

        <div class="cherry-logo">

            <img
                src="public/assets/img/cherry3.png"
                alt="Logo Cherry Make"
            >

        </div>


        <div>

            <h1>
                Cherry <span>Make♡</span>
            </h1>

            <small>
                Maquiagem que realça você ♥
            </small>

        </div>

    </div>

   

    <div class="top-actions">

        <div class="notification">
       ✉

            <span class="number">
                0
            </span>

        </div>


        <div class="vertical-line"></div>


        <div class="user-pill">

            <div class="user-icon">

                <img
                    src="public/assets/img/cherry2.png"
                    alt="Cherry Make"
                >

            </div>


            <div class="user-info">

                <small>
                    Bem-vinda,
                </small>

                <strong>
                    <?php echo htmlspecialchars($nome); ?>
                </strong>

            </div>



        </div>

    </div>


</div>


<div class="card">



    <div class="welcome">


        <div class="welcome-text">

            <h3>
                Bem-vinda de volta,
            </h3>

            <h2>
                <?php echo htmlspecialchars($nome); ?>!
            </h2>

            <p>
                Vamos juntas transformar beleza em confiança.
            </p>

        </div>


        <div class="dots-decoration">

            <span class="d1"></span>
            <span class="d2"></span>
            <span class="d3"></span>
            <span class="d4"></span>
            <span class="d5"></span>
            <span class="d6"></span>

        </div>


    </div>


    <div class="nav">


        

        <a href="index.php?controller=produto&action=index">

            <div class="nav-icon">

                <img
                    src="public/assets/img/produtos3.png"
                    alt="Produtos"
                >

            </div>


            <div class="nav-text">

                <h3>
                    Produtos 
                </h3>

                <p>
                    Cadastre e gerencie seus
                    produtos
                </p>

            </div>

            <div class="nav-arrow">
                ›
            </div>

        </a>


 

        <a href="index.php?controller=venda&action=index">

            <div class="nav-icon">

                <img
                    src="public/assets/img/venda3.png"
                    alt="Vendas"
                >

            </div>


            <div class="nav-text">

                <h3>
                    Vendas
                </h3>

                <p>
                    Registre e acompanhe
                    suas vendas
                </p>

            </div>

            <div class="nav-arrow">
                ›
            </div>

        </a>



        <a href="index.php?controller=variacao&action=index" class="dn-nav-variacao">

            <div class="nav-icon dn-nav-symbol">
                <span aria-hidden="true">❀</span>
            </div>

            <div class="nav-text">

                <h3>
                    Variações
                </h3>

                <p>
                    Gerencie tamanhos,
                    cores e SKUs
                </p>

            </div>

            <div class="nav-arrow">
                ›
            </div>

        </a>



        <a href="index.php?controller=site&action=index">

            <div class="nav-icon">
            <img
                            src="public/assets/img/site3.png"
                            
                        >

            </div>


            <div class="nav-text">

                <h3>
                    Site Oficial
                </h3>

                <p>
                    Acesse e gerencie
                    o site da loja
                </p>

            </div>

            <div class="nav-arrow">
                ›
            </div>

        </a>


    </div>



    <div class="middle">


   

        <div class="middle-box">

            <div class="quote-title">
                Frase do dia ♡
            </div>


            <div class="quote-content">

                <div class="quote-mark">
                    “
                </div>

                <div class="quote-text">

                    Cada detalhe importa,
                    <br>
                    cada cliente também.

                </div>


                <div class="quote-script">

                    Você faz a
                    <br>
                    diferença! ♡

                </div>


                <div class="quote-footer">
                    CHERRY MAKE
                </div>

                <div class="quote-heart">
                    ♥
                </div>

            </div>

        </div>



        <div class="middle-box">

            <div class="sellers-title">
                Nossas Funcionárias ♡
            </div>


            <div class="sellers">


                <div class="seller">

                    <div class="seller-photo">

                        <img
                            src="public/assets/img/boneca2.png"
                            alt="Lara"
                        >

                    </div>

                    <div class="seller-name">
                     Lara
                    </div>

                    <div class="seller-role">
                    Administradora
                    </div>

                </div>


                <div class="seller">

                    <div class="seller-photo">

                        <img
                            src="public/assets/img/boneca1.png"
                            alt="Bruna"
                        >

                    </div>

                    <div class="seller-name">
                  Bruna
                    </div>

                    <div class="seller-role">
                       Vendedora
                    </div>

                </div>


            </div>


        </div>



        <div class="middle-box dn-tip-box">

            <div class="dn-tip-icon">
                <img
                    src="public/assets/img/cherry3.png"
                    alt="Cherry Make"
                >
            </div>

            <h3 class="dn-tip-title">
                Dica Cherry
            </h3>

            <p class="dn-tip-text">
                Mantenha seus produtos e vendas
                sempre atualizados para oferecer
                a melhor experiência!
            </p>

        </div>


    </div>



    <div class="dn-shortcuts">

            <a href="index.php?controller=categoria&action=index" class="dn-big-btn">
                <span class="dn-big-icon" aria-hidden="true">☆</span>
                <span class="dn-big-text">Categorias</span>
                <span class="dn-big-arrow" aria-hidden="true">›</span>
            </a>
            <a href="index.php?controller=relatorio&action=index" class="dn-big-btn">
                <span class="dn-big-icon" aria-hidden="true">✎</span>
                <span class="dn-big-text">Relatórios</span>
                <span class="dn-big-arrow" aria-hidden="true">›</span>
            </a>
            <a href="index.php?controller=fornecedor&action=index" class="dn-big-btn">
                <span class="dn-big-icon" aria-hidden="true">❤</span>
                <span class="dn-big-text">Fornecedor</span>
                <span class="dn-big-arrow" aria-hidden="true">›</span>
            </a>
            <a href="index.php?controller=notafiscal&action=index" class="dn-big-btn">
                <span class="dn-big-icon" aria-hidden="true">✦</span>
                <span class="dn-big-text">Nota fiscal</span>
                <span class="dn-big-arrow" aria-hidden="true">›</span>
            </a>
            <a href="index.php?controller=entrada&action=index" class="dn-big-btn">
                <span class="dn-big-icon" aria-hidden="true">⇪</span>
                <span class="dn-big-text">Entrada</span>
                <span class="dn-big-arrow" aria-hidden="true">›</span>
            </a>

    </div>


</div>


</div>


</body>

</html>

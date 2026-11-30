<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" href="/public/assets/img/cherry.png">

    <title>Cherry Make - Login</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&family=Great+Vibes&display=swap"
          rel="stylesheet">


    <link rel="stylesheet" href="public/assets/css/cherry.css">
<style>
body.pg-login .login-side { display:flex !important; flex-direction:column !important; align-items:center !important; justify-content:center !important; gap:22px !important; }
body.pg-login .login-content { width:min(610px, 100%) !important; display:flex !important; flex-direction:column !important; align-items:stretch !important; gap:22px !important; }
body.pg-login .login-card { width:100% !important; margin:0 !important; }
body.pg-login a.btn-site { position:relative !important; display:flex !important; width:100% !important; min-height:86px !important; box-sizing:border-box !important; margin:0 !important; padding:14px 22px !important; flex:none !important; align-items:center !important; gap:16px !important; border:1px solid rgba(255,255,255,.75) !important; border-radius:20px !important; color:#fff !important; text-decoration:none !important; background:linear-gradient(110deg,#850023 0%,#b80d42 58%,#ef789a 100%) !important; box-shadow:0 10px 25px rgba(133,0,35,.20) !important; }
body.pg-login a.btn-site:hover { transform:translateY(-3px) !important; box-shadow:0 15px 30px rgba(133,0,35,.27) !important; }
body.pg-login .btn-site-icon { width:54px !important; height:54px !important; flex:0 0 54px !important; display:grid !important; place-items:center !important; border-radius:50% !important; color:#97002c !important; background:#fff !important; font-size:28px !important; }
body.pg-login .btn-site-text { min-width:0 !important; flex:1 !important; display:flex !important; flex-direction:column !important; gap:4px !important; }
body.pg-login .btn-site-text strong { color:#fff !important; font-size:21px !important; }
body.pg-login .btn-site-text small { color:#fff !important; font-size:12px !important; }
body.pg-login .btn-site-arrow { color:#fff !important; font-size:32px !important; }
@media(max-width:900px) { body.pg-login .login-side { min-height:0 !important; height:auto !important; padding:28px 18px 42px !important; overflow:visible !important; } body.pg-login .login-content { width:min(610px,100%) !important; } }
@media(max-width:520px) { body.pg-login .btn-site-text strong { font-size:18px !important; } body.pg-login .btn-site-text small { font-size:10px !important; } body.pg-login a.btn-site { min-height:74px !important; padding:10px 13px !important; } body.pg-login .btn-site-icon { width:45px !important; height:45px !important; flex-basis:45px !important; } }
</style>

</head>


<body class="pg-login">


    <div class="login-page">



        <section class="brand-side">


            <div class="carousel" id="carousel">


                <div class="carousel-slide active">

                    <img
                        src="public/assets/img/cherrylogin1.png"
                        alt="Cherry Make"
                        class="imagem-lateral"
                    >

                </div>


                <div class="carousel-slide">

                    <img
                        src="public/assets/img/cherrylogin2.png"
                        alt="Cherry Make"
                        class="imagem-lateral"
                    >

                </div>


                <div class="carousel-slide">

                    <img
                        src="public/assets/img/cherrylogin31.png"
                        alt="Cherry Make"
                        class="imagem-lateral"
                    >

                </div>


                <button
                    class="carousel-button carousel-prev"
                    type="button"
                    id="prevSlide"
                    aria-label="Imagem anterior"
                >
                    ‹
                </button>



                <button
                    class="carousel-button carousel-next"
                    type="button"
                    id="nextSlide"
                    aria-label="Próxima imagem"
                >
                    ›
                </button>



                <div
                    class="carousel-dots"
                    aria-label="Navegação do carrossel"
                >

                    <button
                        class="carousel-dot active"
                        type="button"
                        data-slide="0"
                        aria-label="Imagem 1"
                    ></button>

                    <button
                        class="carousel-dot"
                        type="button"
                        data-slide="1"
                        aria-label="Imagem 2"
                    ></button>

                    <button
                        class="carousel-dot"
                        type="button"
                        data-slide="2"
                        aria-label="Imagem 3"
                    ></button>

                </div>


            </div>


        </section>




        <section class="login-side">


            <div class="login-content">

            <div class="login-card">


                <div class="top-heart">
                    ♥
                </div>


                <h1 class="login-title">
                    Bem-vindo(a)!
                </h1>


                <p class="login-subtitle">
                    Faça login para acessar o sistema da Cherry Make.
                </p>



                <form
                    method="post"
                    action="index.php?controller=auth&action=login"
                >



                    <div class="form-group">

                        <label for="email">
                            E-mail
                        </label>

                        <input
                            class="input"
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Digite seu e-mail"
                            required
                            autocomplete="username"
                        >

                    </div>



                    <div class="form-group">

                        <label for="senha">
                            Senha
                        </label>

                        <input
                            class="input"
                            type="password"
                            id="senha"
                            name="senha"
                            placeholder="Digite sua senha"
                            required
                            autocomplete="current-password"
                        >

                    </div>




                    <button
                        class="btn"
                        type="submit"
                    >
                        Entrar
                    </button>


            </div>

            <!-- Botão para abrir a vitrine pública da Cherry Make -->
            <a href="/index.php?controller=site&action=index" class="btn-site" aria-label="Visitar o site da Cherry Make">
                <span class="btn-site-icon" aria-hidden="true">♡</span>
                <span class="btn-site-text">
                    <strong>Visite nosso site!</strong>
                    <small>Conheça nossos produtos e promoções</small>
                </span>
                <span class="btn-site-arrow" aria-hidden="true">→</span>
            </a>

            </div>

        



        </section>


    </div>



    <script>

        document.addEventListener("DOMContentLoaded", function () {


            const slides =
                document.querySelectorAll(".carousel-slide");


            const dots =
                document.querySelectorAll(".carousel-dot");


            const prevButton =
                document.getElementById("prevSlide");


            const nextButton =
                document.getElementById("nextSlide");


            let slideAtual = 0;


            let intervalo;



            function mostrarSlide(numero) {


                if (numero >= slides.length) {

                    slideAtual = 0;

                }
                else if (numero < 0) {

                    slideAtual = slides.length - 1;

                }
                else {

                    slideAtual = numero;

                }


                slides.forEach(function (slide, index) {

                    slide.classList.toggle(
                        "active",
                        index === slideAtual
                    );

                });


                dots.forEach(function (dot, index) {

                    dot.classList.toggle(
                        "active",
                        index === slideAtual
                    );

                });

            }




            function proximoSlide() {

                mostrarSlide(slideAtual + 1);

                reiniciarCarrossel();

            }



            function slideAnterior() {

                mostrarSlide(slideAtual - 1);

                reiniciarCarrossel();

            }



            function iniciarCarrossel() {

                intervalo = setInterval(function () {

                    mostrarSlide(slideAtual + 1);

                }, 8000);

            }



            function reiniciarCarrossel() {

                clearInterval(intervalo);

                iniciarCarrossel();

            }



            nextButton.addEventListener(
                "click",
                proximoSlide
            );




            prevButton.addEventListener(
                "click",
                slideAnterior
            );



            dots.forEach(function (dot, index) {

                dot.addEventListener(
                    "click",
                    function () {

                        mostrarSlide(index);

                        reiniciarCarrossel();

                    }
                );

            });



            mostrarSlide(0);

            iniciarCarrossel();


        });

    </script>


</body>

</html>

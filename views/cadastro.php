<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="/public/assets/img/cherry.png">
    <title>Cherry Make - Cadastro</title>


    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:opsz,wght@6..96,500;6..96,600;6..96,700&family=Poppins:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="public/assets/css/cherry.css">

</head>


<body class="pg-cadastro">

    <div class="cadastro">

        <div class="container">
            <div class="heart">
                ♥
            </div>
    
            <h1>
                Crie sua conta!
            </h1>
            <p class="subtitle">
                Preencha os dados abaixo para se cadastrar
                <br>
                na Cherry Make.
            </p>

            <form
                action="index.php?controller=usuario&action=store"
                method="POST"
            >

                <div class="form-group">

                    <label for="nome">
                        Nome
                    </label>

                    <input
                        type="text"
                        id="nome"
                        name="nome"
                        placeholder="Digite seu nome"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="email">
                        E-mail
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Digite seu e-mail"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="senha">
                        Senha
                    </label>

                    <input
                        type="password"
                        id="senha"
                        name="senha"
                        placeholder="Digite sua senha"
                        required
                    >

                </div>


                <button
                    class="btn"
                    type="submit"
                >
                    Cadastrar
                </button>

            </form>


            <div class="login-link">

                Já tem uma conta?

                <a href="index.php?controller=auth&action=form">
                    Fazer login
                </a>

            </div>

        </div>

    </div>

</body>

</html>

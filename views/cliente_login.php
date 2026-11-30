<?php
$email = $email ?? '';
$erro = $erro ?? '';
$h = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link
    rel="icon"
    href="/public/assets/img/cherry.png"
>

<title>Login | Cherry Make</title>

<link
    href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:opsz,wght@6..96,500;6..96,600;6..96,700&family=Poppins:wght@300;400;500;600;700&display=swap"
    rel="stylesheet"
>

<link rel="stylesheet" href="public/assets/css/cherry.css">
</head>

<body class="pg-cliente_login">


<div class="login-container">


    <div class="image-space">

        <img
            src="/public/assets/img/logincliente.png"
            alt="Cherry Make"
            onerror="
                this.style.display='none';
                document.getElementById('imagePlaceholder').style.display='flex';
            "
        >

        <div
            class="image-placeholder"
            id="imagePlaceholder"
            style="display:none;"
        >


        </div>

    </div>

    <div class="form-area">

        <div class="form-card">

            <div class="heart">
                ♥
            </div>

            <h1>
                Olá, seja bem-vindo(a)!
            </h1>

            <p class="subtitle">

                Acesse sua conta e continue aproveitando
                <br>
                o melhor da Cherry Make.

            </p>


            <?php if ($erro !== ''): ?>
                <div class="alert alert-error" role="alert">
                    <?= $h($erro) ?>
                </div>
            <?php endif; ?>

            <form
                method="POST"
                action="index.php?controller=cliente&action=login"
                novalidate
            >

                <input type="hidden" name="csrf" value="<?= $h(ClienteController::csrfToken()) ?>">


                <div class="form-group">

                    <label for="email">
                        E-mail
                    </label>

                    <div class="input-wrapper">
                        <input
                            class="input"
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Digite seu e-mail"
                            value="<?= $h($email) ?>"
                            maxlength="100"
                            autocomplete="email"
                            required
                            autofocus
                        >
                        <span class="input-icon">
                            ♡
                        </span>
                    </div>

                </div>



                <div class="form-group">

                    <label for="senha">
                        Senha
                    </label>

                    <div class="input-wrapper">
                        <input
                            class="input"
                            type="password"
                            id="senha"
                            name="senha"
                            placeholder="Digite sua senha"
                            autocomplete="current-password"
                            required
                        >
                        <span
                            class="input-icon"
                            style="cursor:pointer;"
                            onclick="mostrarSenha()"
                            id="olho"
                        >
                            ◉
                        </span>
                    </div>

                </div>



                <button
                    type="submit"
                    class="btn-login"
                >
                    Entrar
                    &nbsp; →
                </button>

            </form>


            <div class="divider">

                <span>ou</span>

            </div>


            <a
                href="index.php?controller=cliente&action=cadastro"
                class="btn-cadastro"
            >

                ♡
                &nbsp;
                Criar uma nova conta

            </a>


            <div class="footer-text">

                ♥ Juntas por uma beleza real!

            </div>

        </div>

    </div>

</div>


<script>

function mostrarSenha(){

    const senha = document.getElementById('senha');

    if(senha.type === 'password'){

        senha.type = 'text';

    }else{

        senha.type = 'password';

    }

}

</script>

</body>

</html>

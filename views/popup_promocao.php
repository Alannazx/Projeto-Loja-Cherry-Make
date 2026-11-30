<style>
.promo-overlay {
    position: fixed;
    inset: 0;
    z-index: 10000;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 16px;
    box-sizing: border-box;
    background: rgba(80, 0, 20, .45);
    font-family: "Poppins", Arial, sans-serif;
}
.promo-overlay[hidden] {
    display: none;
}
.promo-overlay * {
    box-sizing: border-box;
}
.promo-card {
    position: relative;
    width: 100%;
    max-width: 400px;
    max-height: 100%;
    overflow-y: auto;
    padding: 36px 30px 24px;
    text-align: center;
    background: #fff9fb;
    border: 1px solid #f0c8d2;
    border-radius: 22px;
    box-shadow: 0 25px 70px rgba(80, 0, 20, .25);
}
.promo-fechar {
    position: absolute;
    top: 10px;
    right: 14px;
    border: 0;
    background: transparent;
    color: #a9002c;
    font-size: 28px;
    cursor: pointer;
}
.promo-coracao {
    color: #e85d83;
    font-size: 30px;
    line-height: 1;
}
.promo-titulo {
    margin: 8px 0;
    color: #a9002c;
    font-family: "Bodoni Moda", Georgia, serif;
    font-size: 28px;
}
.promo-texto {
    margin: 0 0 20px;
    color: #87626c;
    font-size: 13px;
}
.promo-form {
    display: flex;
    flex-direction: column;
    gap: 12px;
}
.promo-form input {
    width: 100%;
    height: 48px;
    padding: 0 16px;
    border: 1.5px solid #f2b7c7;
    border-radius: 12px;
    background: #fff;
    color: #4d202b;
    font-family: inherit;
    font-size: 16px;
    outline: none;
}
.promo-form input:focus {
    border-color: #a9002c;
}
.promo-form button {
    height: 48px;
    border: 0;
    border-radius: 24px;
    background: #a9002c;
    color: #fff;
    font-family: inherit;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
}
.promo-form button:hover {
    background: #82001f;
}
.promo-form button:disabled {
    opacity: .6;
    cursor: default;
}
.promo-aviso {
    margin: 12px 0 0;
    color: #87626c;
    font-size: 11px;
}
.promo-mensagem {
    margin: 10px 0 0;
    color: #a9002c;
    font-size: 13px;
    font-weight: 600;
}
</style>
<div class="promo-overlay" id="promoOverlay" hidden>
    <div class="promo-card" role="dialog" aria-modal="true" aria-labelledby="promoTitulo">
        <button type="button" class="promo-fechar" id="promoFechar" aria-label="Fechar">×</button>
        <div class="promo-coracao">♥</div>
        <h2 class="promo-titulo" id="promoTitulo">Promoções Cherry</h2>
        <p class="promo-texto">Cadastre-se e receba nossas ofertas por e-mail.</p>
        <form class="promo-form" id="promoForm">
            <input type="text" name="nome" placeholder="Seu nome" aria-label="Seu nome" maxlength="100" required>
            <input type="email" name="email" placeholder="Seu Gmail" aria-label="Seu Gmail" maxlength="150" required>
            <button type="submit">QUERO RECEBER</button>
        </form>
        <p class="promo-aviso">Ao se cadastrar, você aceita receber e-mails promocionais.</p>
        <p class="promo-mensagem" id="promoMensagem" aria-live="polite"></p>
    </div>
</div>
<script>
(function () {
    const chave = 'cherryPromoVisto2';
    const overlay = document.getElementById('promoOverlay');
    const form = document.getElementById('promoForm');
    const fechar = document.getElementById('promoFechar');
    const mensagem = document.getElementById('promoMensagem');

    if (!overlay || !form || !fechar || !mensagem) return;

    try {
        if (localStorage.getItem(chave)) return;
    } catch (erro) {}

    setTimeout(function () {
        overlay.hidden = false;
        try {
            localStorage.setItem(chave, '1');
        } catch (erro) {}
    }, 5000);

    fechar.addEventListener('click', function () {
        overlay.hidden = true;
    });

    document.addEventListener('keydown', function (evento) {
        if (evento.key === 'Escape') overlay.hidden = true;
    });

    form.addEventListener('submit', async function (evento) {
        evento.preventDefault();

        const botao = form.querySelector('button');
        botao.disabled = true;
        mensagem.textContent = 'Enviando...';

        try {
            const resposta = await fetch('index.php?controller=promocao&action=inscrever', {
                method: 'POST',
                body: new FormData(form)
            });
            const dados = await resposta.json();

            mensagem.textContent = dados.mensagem;

            if (!dados.sucesso) {
                botao.disabled = false;
                return;
            }

            form.hidden = true;
            form.style.display = 'none';
            setTimeout(function () {
                overlay.hidden = true;
            }, 2000);
        } catch (erro) {
            mensagem.textContent = 'Não foi possível enviar. Tente novamente.';
            botao.disabled = false;
        }
    });
})();
</script>

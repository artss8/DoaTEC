/*
 * DoaTEC — assets/js/app.js
 * Dono: Pessoa 3 · PRONTO (carregado pelo footer.php em todas as páginas)
 *
 * Só conforto de uso. Nenhuma regra ou segurança mora aqui: o PHP valida tudo.
 */

// Botão de olho nos campos de senha: <button data-mostrar-senha="id_do_campo">
document.addEventListener('click', function (evento) {
    var botao = evento.target.closest('[data-mostrar-senha]');
    if (!botao) {
        return;
    }
    var campo = document.getElementById(botao.getAttribute('data-mostrar-senha'));
    if (campo.type === 'password') {
        campo.type = 'text';
        botao.setAttribute('aria-label', 'Esconder senha');
    } else {
        campo.type = 'password';
        botao.setAttribute('aria-label', 'Mostrar senha');
    }
});

document.addEventListener('submit', function (evento) {
    var form = evento.target;

    // Formulários com data-confirmar="texto" pedem confirmação antes de enviar
    // (o botao_acao() de componentes.php usa isso em Cancelar, Remover, Pausar).
    var pergunta = form.getAttribute('data-confirmar');
    if (pergunta && !window.confirm(pergunta)) {
        evento.preventDefault();
        return;
    }

    // Desabilita o botão depois do clique para não enviar duas vezes.
    var botoes = form.querySelectorAll('button[type="submit"]');
    botoes.forEach(function (botao) {
        setTimeout(function () { botao.disabled = true; }, 0);
    });
});

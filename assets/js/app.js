// Só conforto de uso (Arthur): mostrar senha, confirmar ação e evitar clique duplo.
// Nenhuma regra mora aqui, o PHP valida tudo de novo.

// Botão de olho: <button data-mostrar-senha="id_do_campo">
document.addEventListener('click', function (evento) {
    var botao = evento.target.closest('[data-mostrar-senha]');
    if (!botao) {
        return;
    }
    var campo = document.getElementById(botao.getAttribute('data-mostrar-senha'));
    var escondida = campo.type === 'password';
    campo.type = escondida ? 'text' : 'password';
    botao.setAttribute('aria-label', escondida ? 'Esconder senha' : 'Mostrar senha');
});

// Avisa na hora, antes de enviar: data-igual-a="id" (confirmação de senha) e
// data-diferente-de="id" (senha nova igual à atual). O PHP confere de novo.
document.addEventListener('input', function () {
    document.querySelectorAll('[data-igual-a], [data-diferente-de]').forEach(function (campo) {
        var igual = document.getElementById(campo.getAttribute('data-igual-a'));
        var diferente = document.getElementById(campo.getAttribute('data-diferente-de'));
        var aviso = '';
        if (igual && campo.value !== '' && campo.value !== igual.value) {
            aviso = 'As senhas não são iguais.';
        } else if (diferente && campo.value !== '' && campo.value === diferente.value) {
            aviso = 'A nova senha precisa ser diferente da atual.';
        }
        campo.setCustomValidity(aviso);
    });
});

document.addEventListener('submit', function (evento) {
    var form = evento.target;

    // data-confirmar vem do botao_acao() (ex.: Cancelar intenção, Remover item, Encerrar)
    var pergunta = form.getAttribute('data-confirmar');
    if (pergunta && !window.confirm(pergunta)) {
        evento.preventDefault();
        return;
    }

    // desabilita depois que o envio começou, para não mandar duas vezes
    form.querySelectorAll('button[type="submit"]').forEach(function (botao) {
        setTimeout(function () { botao.disabled = true; }, 0);
    });
});

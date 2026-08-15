// Volta pra página anterior do site, se houver uma no histórico do
// navegador. Se a pessoa abriu a tela de preferências direto (por link
// externo, favorito, ou digitando a URL), não existe "página anterior" —
// nesse caso manda pro feed como destino padrão, em vez de deixar o botão
// sem fazer nada.
function voltarPagina(event) {
    if (event) event.preventDefault();

    if (document.referrer && window.history.length > 1) {
        window.history.back();
    } else {
        window.location.href = '../feed.php';
    }
}

// Aplica as preferências salvas no localStorage (tamanho de fonte e tema).
//
// Esse script é carregado em duas situações diferentes:
// 1. Na própria página de preferências (paginas/preferencias.php), onde o
//    script embutido chama aplicarPreferencias() sempre que o usuário muda
//    um dos <select>.
// 2. Em outras páginas (como feed.php), só pra aplicar automaticamente o
//    que já foi salvo antes — por isso a função não pode depender de
//    elementos que só existem na tela de preferências.

function aplicarPreferencias() {
    const fontSize = localStorage.getItem('fontSize');
    const theme = localStorage.getItem('theme');

    if (fontSize) {
        document.body.style.fontSize = fontSize;
    }

    if (theme === 'dark') {
        document.body.classList.add('tema-escuro');
    } else {
        document.body.classList.remove('tema-escuro');
    }
}

// Aplica assim que a página carrega, em qualquer lugar que este script
// esteja incluído — é isso que faz a preferência "seguir" o usuário pelo
// site, e não só funcionar dentro da própria tela de Preferências.
document.addEventListener('DOMContentLoaded', aplicarPreferencias);
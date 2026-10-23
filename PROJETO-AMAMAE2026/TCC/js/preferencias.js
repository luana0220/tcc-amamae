// preferências do usuário: tamanho da fonte e tema (claro ou escuro).
//
// Como funciona:
// -escolhas salvas no localStorage aplicada em todas as páginas
// -carregamento em todas as páginas
function voltarPagina(event) {
    if (event) event.preventDefault();

    if (document.referrer && window.history.length > 1) {
        window.history.back();
    } else {
        window.location.href = '../feed.php';
    }
}

(function () {
    if (window.__amamaePrefs) return;
    window.__amamaePrefs = true;

    // Versões antigas guardavam o tamanho em px ("14px", "18px", "22px").
    var FONTES_VALIDAS = ['pequena', 'media', 'grande'];
    var LEGADO = { '14px': 'pequena', '18px': 'media', '22px': 'grande' };

    function ler(chave) {
        try { return localStorage.getItem(chave); } catch (e) { return null; }
    }

    function obterPreferencias() {
        var f = ler('fontSize');
        if (LEGADO[f]) f = LEGADO[f];
        if (FONTES_VALIDAS.indexOf(f) === -1) f = 'media';
        return { fonte: f, tema: ler('theme') === 'dark' ? 'dark' : 'light' };
    }

    function aplicarPreferencias() {
        var p = obterPreferencias();
        var root = document.documentElement;
        var escuro = p.tema === 'dark';

        root.setAttribute('data-fonte', p.fonte);
        root.classList.toggle('tema-escuro', escuro);
        // faz os componentes do Bootstrap 5.3 (cards, modais...) acompanharem
        root.setAttribute('data-bs-theme', escuro ? 'dark' : 'light');
    }

    window.obterPreferencias = obterPreferencias;
    window.aplicarPreferencias = aplicarPreferencias;

    // aplica imediatamente (estamos no <head>, o <html> já existe)
    aplicarPreferencias();

    // mudou em outra aba, ou voltou pelo botão "voltar" (cache do navegador)
    window.addEventListener('storage', aplicarPreferencias);
    window.addEventListener('pageshow', aplicarPreferencias);
})();


// Preferências do usuário: tamanho da fonte e tema (claro/escuro).
//
// Como funciona:
// - As escolhas ficam salvas no localStorage ('fontSize' e 'theme'), então
//   valem para o site inteiro (mesma origem).
// - Este script precisa ser carregado no <head> de TODA página, sem "defer":
//   assim a preferência é aplicada antes de a página aparecer e não existe
//   "piscada" de tema claro antes de virar escuro.
// - Ele não mexe em elementos da página: só troca atributos/classes no <html>.
//   O CSS (css/base.css) faz o resto:
//     html[data-fonte="pequena|media|grande"]  -> muda a fonte-base (rem)
//     html.tema-escuro                         -> redefine as variáveis de cor
// - É seguro carregar duas vezes na mesma página.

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

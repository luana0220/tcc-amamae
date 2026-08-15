(function () {
    const estaDentroDePaginas = window.location.pathname.includes('/paginas/');
    const caminhoBase = estaDentroDePaginas ? '../actions/' : 'actions/';

    function atualizarBadge() {
        fetch(caminhoBase + 'buscar_notificacoes.php')
            .then(resp => resp.json())
            .then(notificacoes => {
                const badge = document.getElementById('badge-notificacoes');
                if (!badge) return;

                const total = Array.isArray(notificacoes) ? notificacoes.length : 0;

                if (total > 0) {
                    badge.textContent = total > 9 ? '9+' : total;
                    badge.style.display = 'inline-block';
                } else {
                    badge.style.display = 'none';
                }
            })
            .catch(err => console.error('Erro ao buscar notificações:', err));
    }

    document.addEventListener('DOMContentLoaded', () => {
        atualizarBadge();
        // Verifica de novo a cada 30s, pra pegar notificações novas sem
        // precisar recarregar a página inteira.
        setInterval(atualizarBadge, 30000);
    });
})();

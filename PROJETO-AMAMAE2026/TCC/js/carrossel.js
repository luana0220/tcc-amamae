function ativarCarrosseis() {

    const cards = document.querySelectorAll('.doacao-card');

    cards.forEach((card, postIndex) => {

        const post = posts[postIndex];
        const imagens = post.imagens || [];

        if (imagens.length <= 1) {
            const antBtn = card.querySelector('.ant-btn');
            const proxBtn = card.querySelector('.prox-btn');

            if (antBtn) antBtn.style.display = 'none';
            if (proxBtn) proxBtn.style.display = 'none';

            return;
        }

        const imagem = card.querySelector('.imagem-principal');
        const indicadores = card.querySelectorAll('.indicador');
        const antBtn = card.querySelector('.ant-btn');
        const proxBtn = card.querySelector('.prox-btn');

        let imagemAtual = 0;

        function mostrarImagem(index) {

            if (index < 0) {
                index = imagens.length - 1;
            }

            if (index >= imagens.length) {
                index = 0;
            }

            imagemAtual = index;

            const caminho = imagens[imagemAtual];

            imagem.src =
                `uploads/posts/${encodeURIComponent(caminho.split('/').pop())}`;

            indicadores.forEach((indicador, i) => {
                indicador.classList.toggle(
                    'ativo',
                    i === imagemAtual
                );
            });
        }

        antBtn.addEventListener('click', () => {
            mostrarImagem(imagemAtual - 1);
        });

        proxBtn.addEventListener('click', () => {
            mostrarImagem(imagemAtual + 1);
        });

    });
}
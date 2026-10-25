//função para evitar ataques XSS, ela tranforma caracteres especiais em HTML puro
function escaparHTML(caractere) {
    if (caractere === null || caractere === undefined) {
        return '';
    }

    return String(caractere).replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function botaoPostForm(post_id) {
    if (typeof usuarioTipo === 'undefined') return '';

    if (usuarioTipo === 'mae') {
        return `<button class="btn btn-primary" onclick="abrirSolicitacao(${post_id})">
                    Quero Receber
                </button>`;
    }

    if (usuarioTipo === 'doador') {
        return `<button class="btn btn-primary" onclick="abrirDoacao(${post_id})">
                    Quero Doar
                </button>`;
    }

    if (usuarioTipo === 'ong') {
        return `<button class="btn btn-primary" onclick="abrirRecebimento(${post_id})">
                    Quero Receber
                </button>`;
    }

    return '';
}
//função para gerar posts
function gerarPosts(posts) {
    const feed = document.getElementById('feed');
    feed.innerHTML = ``;
    posts.forEach(post => {
        console.log(post.caminho_imagem);
        const data = new Date(post.criado_em.replace(' ', 'T'));

        const nome = escaparHTML(post.nome);
        const tipo = escaparHTML(post.tipo);
        const descricao = escaparHTML(post.descricao);
        const categoria = escaparHTML(post.categoria);
        const observacoes = escaparHTML(post.observacoes);
        const quantidade = escaparHTML(post.quantidade);
        const localizacao = (post.bairro ? escaparHTML(post.bairro) + ', ' : '')
            + escaparHTML(post.cidade) + '/' + escaparHTML(post.estado);
        const rotulosEntrega = {
            consigo_entregar: 'Consigo entregar',
            preciso_que_busquem: 'Preciso que busquem'
        };
        const validadeHTML = post.categoria === 'Alimentos' && post.data_limite
            ? `<div class="informacao">
                <span class="titulo">Validade:</span>
                <span class="valor">${formatarData(post.data_limite)}</span>
            </div>`
            : '';
        const entregaHTML = rotulosEntrega[post.entrega]
            ? `<div class="informacao">
                <span class="titulo">Entrega:</span>
                <span class="valor">${rotulosEntrega[post.entrega]}</span>
            </div>`
            : '';

        const imagens = post.imagens || [];

        const imagemInicial = imagens.length > 0
            ? imagens[0]
            : post.caminho_imagem;

        const imagemHTML = imagemInicial
            ? `<img 
        src="uploads/posts/${encodeURIComponent(imagemInicial.split('/').pop())}" 
        alt="Imagem da doação" 
        class="imagem-principal"
      >`
            : `<span class="sem-imagem">Imagem não disponível</span>`;

        const indicadoresHTML = imagens.map((_, index) => `
            <span class="indicador ${index === 0 ? 'ativo' : ''}"></span>`).join('');

        feed.innerHTML += `
        
        <div class="doacao-card">

        <!-- Cabeçalho -->
        <div class="doacao-header">
            <span class="info nome">
                <strong>Nome:</strong> ${nome}
            </span>

            <span class="info tipo">
                <strong>Tipo:</strong> ${tipo}
            </span>

            <span class="info data">
                ${tempoRelativo(data)}
            </span>
        </div>


        <!-- Imagens -->
        <div class="imagens-slider">

            <button class="ant-btn"><img src="image/arrow.png" alt="Imagem anterior"></button>

            <div class="doacao-imagens">
                ${imagemHTML}

                <div class="indicadores"> ${indicadoresHTML} </div>
            </div>

            <button class="prox-btn"><img src="image/arrow.png" alt="Imagem próxima"></button>

        </div>


        <!-- Descrição -->
        <div class="doacao-descricao">
            <strong>Descrição:</strong> ${descricao}
        </div>


        <!-- Informações -->
        <div class="doacao-informacoes">

            <div class="informacao">
                <span class="titulo">Categoria:</span>
                <span class="valor">${categoria}</span>
            </div>

            <div class="informacao">
                <span class="titulo">Quantidade:</span>
                <span class="valor">${quantidade} unidade(s)</span>
            </div>

            <div class="informacao">
                <span class="titulo">Localização:</span>
                <span class="valor">${localizacao}</span>
            </div>

            ${validadeHTML}

            ${entregaHTML}

        </div>


        <!-- Observações -->
        <div class="doacao-observacoes">
            <strong>Observações:</strong>
           ${observacoes}
        </div>
        <div class="d-flex justify-content-center mt-3">
                    ${botaoPostForm(post.id)}
                </div>

    </div>
        `;

    });
    ativarCarrosseis();

}

//converte para que seja exibido a quanto tempo o post foi postado
function tempoRelativo(dataPost) {

    const agora = new Date();
    const data = new Date(dataPost);

    const diferenca = Math.floor((agora - data) / 1000);
    let tempo = 0;
    if (diferenca < 60) {

        if (diferenca === 1) {
            return `há ${diferenca} segundo`;
        }
        return `há ${diferenca} segundos`;
    }

    if (diferenca < 3600) {
        tempo = Math.floor(diferenca / 60);
        if (tempo === 1) {
            return `há ${tempo} minuto`;
        }
        return `há ${tempo} minutos`;
    }

    if (diferenca < 86400) {
        tempo = Math.floor(diferenca / 3600);
        if (tempo === 1) {
            return `há ${tempo} hora`;
        }
        return `há ${tempo} horas`;
    }

    if (diferenca < 2592000) {
        tempo = Math.floor(diferenca / 86400);
        if (tempo === 1) {
            return `há ${tempo} dia`;
        }
        return `há ${tempo} dias`;
    }

    if (diferenca < 31536000) {
        const tempo = Math.floor(diferenca / 2592000);
        if (tempo === 1) {
            return `há ${tempo} mês`;
        }
        return `há ${tempo} meses`;
    }

    tempo = Math.floor(diferenca / 31536000);
    if (tempo === 1) {
        return `há ${tempo} ano`;
    }
    return `há ${tempo} anos`;
}

function formatarData(data) {
    if (!data) return 'Não informado';

    const partes = data.split("-");

    return `${partes[2]}/${partes[1]}/${partes[0]}`;
}
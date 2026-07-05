

//função para gerar posts
function gerarPosts(posts) {
    const feed = document.getElementById('feed');
    feed.innerHTML = ``;
    posts.forEach(post => {
        const data = new Date(post.criado_em.replace(' ', 'T'));
        feed.innerHTML += `
        <div class="card shadow-sm mb-4">

            <div class="card-header">
                <div class="info-post">
                    <strong>${post.nome}</strong>
                    <small class="text-muted"> • ${tempoRelativo(data)}</small>
                </div>
                    <span class="badge meuBadge tipo">${post.tipo}</span>
            </div>

            <div class="imagem-post">
                <img src="${post.caminho_imagem}" alt="Imagem da doação" >
            </div>

            <div class="card-body">
                <h5 class="card-title">${post.descricao}</h5>
                <div class="d-flex flex-wrap justify-content-between mt-3 w-100">

                    <span class="badge meuBadge infos">
                        <i class="bi bi-tag"></i> ${post.categoria} 
                    </span>

                    <span class="badge meuBadge infos">
                        <i class="bi bi-box-seam"></i> ${post.quantidade} unidade(s)
                    </span>

                    <span class="badge meuBadge infos">
                        <i class="bi bi-geo-alt"></i> ${post.distancia.toFixed(1)} km
                    </span>

                    <span class="badge meuBadge infos">
                        <i class="bi bi-calendar"></i> ${formatarData(post.data_limite)}
                    </span>
                    
                </div>
                <div class="d-flex justify-content-center mt-3">
                    <button class="btn btn-primary">Solicitar Doação</button>
                </div>
            </div>
        </div>
        `;

    });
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

    const partes = data.split("-");

    return `${partes[2]}/${partes[1]}/${partes[0]}`;
}


function openAlterarFoto() {
    const input = document.getElementById('fotoPerfil');

    if (input) {
        input.click();
    }
}

document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('fotoPerfil');
    const form = document.getElementById('formFotoPerfil');

    if (input && form) {
        input.addEventListener('change', function () {
            if (this.files.length > 0) {
                form.submit();
            }
        });
    }
});

function openEditarPerfil() {
    const modal = document.getElementById('containerEditarPerfil');
    if (modal) modal.style.display = 'block';
}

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
function ativarCarrosseisMeusPosts() {

    const cards = document.querySelectorAll('.doacao-card');

    cards.forEach(card => {

        const imagens = card.querySelectorAll('.imagem-principal');
        const botaoAnterior = card.querySelector('.ant-btn');
        const botaoProximo = card.querySelector('.prox-btn');
        const indicadores = card.querySelectorAll('.indicador');

        // Se não houver imagens, não faz nada
        if (imagens.length === 0) {
            return;
        }

        // Se houver apenas uma imagem, esconde as setas
        if (imagens.length === 1) {

            if (botaoAnterior) {
                botaoAnterior.style.display = 'none';
            }

            if (botaoProximo) {
                botaoProximo.style.display = 'none';
            }

            return;
        }

        let imagemAtual = 0;

        function mostrarImagem(index) {

            // Remove a imagem ativa de todas
            imagens.forEach(imagem => {
                imagem.classList.remove('ativa');
            });

            // Remove o indicador ativo de todos
            indicadores.forEach(indicador => {
                indicador.classList.remove('ativo');
            });

            // Faz o índice voltar para o final
            if (index < 0) {
                index = imagens.length - 1;
            }

            // Faz o índice voltar para o começo
            if (index >= imagens.length) {
                index = 0;
            }

            imagemAtual = index;

            // Ativa a imagem escolhida
            imagens[imagemAtual].classList.add('ativa');

            // Ativa o indicador correspondente
            if (indicadores[imagemAtual]) {
                indicadores[imagemAtual].classList.add('ativo');
            }
        }

        // Botão anterior
        if (botaoAnterior) {
            botaoAnterior.addEventListener('click', function () {
                mostrarImagem(imagemAtual - 1);
            });
        }

        // Botão próximo
        if (botaoProximo) {
            botaoProximo.addEventListener('click', function () {
                mostrarImagem(imagemAtual + 1);
            });
        }

        // Clique nos indicadores
        indicadores.forEach((indicador, index) => {

            indicador.addEventListener('click', function () {
                mostrarImagem(index);
            });

        });

        // Começa mostrando a primeira imagem
        mostrarImagem(0);
    });
}

function ativarBotoesApagar() {

    const botoes = document.querySelectorAll('.btn-apagar-post');

    botoes.forEach(botao => {

        botao.addEventListener('click', async function () {

            const postId = this.dataset.postId;

            const confirmar = confirm(
                'Tem certeza que deseja apagar esta postagem?'
            );

            if (!confirmar) {
                return;
            }

            try {

                const resposta = await fetch(
                    '../actions/apagarPosts.php',
                    {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]')?.content || ''
                        },
                        body: JSON.stringify({
                            post_id: postId
                        })
                    }
                );

                const texto = await resposta.text();

                console.log("STATUS:", resposta.status);
                console.log("RESPOSTA DO PHP:", texto);

                let resultado;

                try {
                    resultado = JSON.parse(texto);
                } catch (erro) {
                    console.error(
                        "O PHP não retornou JSON válido:",
                        texto
                    );

                    alert("Erro no servidor. Veja o Console (F12).");
                    return;
                }

                if (resultado.sucesso) {

                    const card = document.querySelector(
                        `.doacao-card[data-post-id="${postId}"]`
                    );

                    if (card) {
                        card.remove();
                    }

                } else {

                    alert(resultado.mensagem);

                }

            } catch (erro) {

                console.error("Erro no fetch:", erro);

                alert(
                    'Não foi possível apagar a postagem.'
                );
            }

        });

    });
}

function gerarMeusPosts(posts) {


    const container = document.getElementById('meus-posts');



    container.innerHTML = '';

    if (posts.length === 0) {
        container.innerHTML = `
            <div class="sem-posts">
                ${isOwnProfile ? 'Você ainda não possui nenhuma publicação.' : 'Este perfil ainda não possui nenhuma publicação.'}
            </div>
        `;
        return;
    }

    posts.forEach(post => {

        const data = new Date(
            post.criado_em.replace(' ', 'T')
        );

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

        const imagens = Array.isArray(post.imagens)
            ? post.imagens
            : [];

        const imagemHTML = imagens.map((imagem, index) => {

            return `
        <img
            src="../${imagem}"
            alt="Imagem ${index + 1} da doação"
            class="imagem-principal ${index === 0 ? 'ativa' : ''}"
        >
    `;

        }).join('');

        const indicadoresHTML = imagens.map((_, index) => {

            return `
        <span
            class="indicador ${index === 0 ? 'ativo' : ''}"
            data-index="${index}">
        </span>
    `;

        }).join('');
        container.innerHTML += `

        <div class="doacao-card" data-post-id="${post.id}">

            <!-- Cabeçalho -->
            <div class="doacao-header">

                <span class="info nome">
                    <strong>${isOwnProfile ? 'Sua publicação' : escaparHTML(profileName)}</strong>
                </span>

                <span class="info tipo">
                    <strong>Tipo:</strong> ${tipo}
                </span>

                <span class="info data">
                    ${tempoRelativo(data)}
                </span>

            </div>


            <!-- Carrossel -->
            <div class="imagens-slider">

                <button 
                    class="ant-btn" 
                    type="button"
                >
                    <img 
                        src="../image/arrow.png" 
                        alt="Imagem anterior"
                    >
                </button>


                <div class="doacao-imagens">

                    ${imagemHTML}

                    <div class="indicadores">
                        ${indicadoresHTML}
                    </div>

                </div>


                <button 
                    class="prox-btn" 
                    type="button"
                >
                    <img 
                        src="../image/arrow.png" 
                        alt="Imagem próxima"
                    >
                </button>

            </div>


            <!-- Descrição -->
            <div class="doacao-descricao">
                <strong>Descrição:</strong>
                ${descricao}
            </div>


            <!-- Informações -->
            <div class="doacao-informacoes">

                <div class="informacao">
                    <span class="titulo">Categoria:</span>
                    <span class="valor">
                        ${categoria}
                    </span>
                </div>

                <div class="informacao">
                    <span class="titulo">Quantidade:</span>
                    <span class="valor">
                        ${quantidade} unidade(s)
                    </span>
                </div>

                <div class="informacao">
                    <span class="titulo">Localização:</span>
                    <span class="valor">
                        ${localizacao}
                    </span>
                </div>

                ${validadeHTML}

                ${entregaHTML}

            </div>


            <!-- Observações -->
            <div class="doacao-observacoes">

                <strong>Observações:</strong>

                ${observacoes}

            </div>


            ${isOwnProfile ? `
            <!-- Apagar -->
            <div class="post-acoes-proprietario d-flex justify-content-center mt-3">
                <button
                    type="button"
                    class="btn btn-danger btn-apagar-post"
                    data-post-id="${post.id}"
                >
                    Excluir publicação
                </button>
            </div>` : ''}

        </div>

        `;
    });

    ativarCarrosseisMeusPosts();
    if (isOwnProfile) {
        ativarBotoesApagar();
    }
}
const listaInstituicoes = document.getElementById('instituicoes-lista');
const estadoInstituicoes = document.getElementById('instituicoes-estado');
const textoLocalizacao = document.getElementById('localizacao-texto');
const botaoLocalizacao = document.getElementById('localizacao-botao');
const CHAVE_LOCALIZACAO = 'amamae_localizacao';
let requisicaoAtual = 0;
let tipoAtual = '';
let localizacaoAtual = lerLocalizacao();

function lerLocalizacao() {
    try {
        const salva = JSON.parse(sessionStorage.getItem(CHAVE_LOCALIZACAO));
        if (salva && Number.isFinite(salva.lat) && Number.isFinite(salva.lon)) {
            return { lat: salva.lat, lon: salva.lon };
        }
    } catch (erro) {
        return null;
    }
    return null;
}

function salvarLocalizacao(localizacao) {
    try {
        if (localizacao) {
            sessionStorage.setItem(CHAVE_LOCALIZACAO, JSON.stringify(localizacao));
        } else {
            sessionStorage.removeItem(CHAVE_LOCALIZACAO);
        }
    } catch (erro) {
        return;
    }
}

function mostrarLocalizacao(estado, mensagem) {
    const estados = {
        padrao: ['Ordenado pelo endereço do seu cadastro.', 'Usar minha localização', 'btn-primary'],
        buscando: ['Obtendo sua localização...', 'Usar minha localização', 'btn-primary'],
        ativo: ['Ordenado pela sua localização atual.', 'Voltar ao endereço do cadastro', 'btn-outline'],
        erro: [mensagem, 'Tentar de novo', 'btn-primary']
    };
    const [texto, rotulo, classe] = estados[estado];
    textoLocalizacao.textContent = texto;
    botaoLocalizacao.textContent = rotulo;
    botaoLocalizacao.className = 'btn ' + classe + ' localizacao-botao';
    botaoLocalizacao.disabled = estado === 'buscando';
    botaoLocalizacao.dataset.estado = estado;
    document.getElementById('localizacao').dataset.estado = estado;
}

function mensagemErroLocalizacao(erro) {
    if (erro && erro.code === 1) {
        return 'Você não autorizou o acesso à localização. Pode liberar nas configurações do navegador.';
    }
    return 'Não foi possível obter sua localização agora.';
}

function usarLocalizacao() {
    if (!('geolocation' in navigator)) {
        mostrarLocalizacao('erro', 'Seu navegador não permite usar a localização.');
        return;
    }
    mostrarLocalizacao('buscando');
    navigator.geolocation.getCurrentPosition(posicao => {
        localizacaoAtual = {
            lat: Number(posicao.coords.latitude.toFixed(6)),
            lon: Number(posicao.coords.longitude.toFixed(6))
        };
        salvarLocalizacao(localizacaoAtual);
        mostrarLocalizacao('ativo');
        carregarInstituicoes(tipoAtual);
    }, erro => {
        mostrarLocalizacao('erro', mensagemErroLocalizacao(erro));
    }, { enableHighAccuracy: true, timeout: 10000, maximumAge: 300000 });
}

function voltarAoCadastro() {
    localizacaoAtual = null;
    salvarLocalizacao(null);
    mostrarLocalizacao('padrao');
    carregarInstituicoes(tipoAtual);
}

function criarElemento(tag, classe, texto) {
    const elemento = document.createElement(tag);
    if (classe) {
        elemento.className = classe;
    }
    if (texto !== undefined && texto !== null) {
        elemento.textContent = texto;
    }
    return elemento;
}

function formatarDistancia(instituicao) {
    if (instituicao.distancia_km === null || instituicao.distancia_km === undefined || instituicao.distancia_km === '') {
        return [instituicao.cidade, instituicao.estado].filter(Boolean).join(' / ');
    }
    const km = Number(instituicao.distancia_km).toLocaleString('pt-BR', { minimumFractionDigits: 1, maximumFractionDigits: 1 });
    return 'a ' + km + ' km';
}

function criarInformacao(titulo, valor) {
    const bloco = criarElemento('div', 'informacao');
    bloco.appendChild(criarElemento('span', 'titulo', titulo));
    bloco.appendChild(criarElemento('span', 'valor', valor || 'Não informado'));
    return bloco;
}

function criarBotao(texto, href, classe, novaAba) {
    const botao = criarElemento('a', 'btn btn-sm ' + classe, texto);
    botao.href = href;
    if (novaAba) {
        botao.target = '_blank';
        botao.rel = 'noopener noreferrer';
    }
    return botao;
}

function linkSeguro(site) {
    try {
        const url = new URL(/^https?:\/\//i.test(site) ? site : 'https://' + site);
        return url.protocol === 'http:' || url.protocol === 'https:' ? url.href : null;
    } catch (erro) {
        return null;
    }
}

function criarCard(instituicao) {
    const card = criarElemento('article', 'doacao-card instituicao-card');

    const cabecalho = criarElemento('div', 'doacao-header');
    cabecalho.appendChild(criarElemento('span', 'info nome', instituicao.nome));
    cabecalho.appendChild(criarElemento('span', 'info tipo', instituicao.tipo_label || instituicao.tipo));
    cabecalho.appendChild(criarElemento('span', 'info data', formatarDistancia(instituicao)));
    card.appendChild(cabecalho);

    if (instituicao.descricao) {
        card.appendChild(criarElemento('p', 'doacao-descricao', instituicao.descricao));
    }

    const endereco = [instituicao.endereco, instituicao.bairro].filter(Boolean).join(', ');
    const cidade = [instituicao.cidade, instituicao.estado].filter(Boolean).join(' / ');
    const informacoes = criarElemento('div', 'doacao-informacoes');
    informacoes.appendChild(criarInformacao('Endereço', endereco));
    informacoes.appendChild(criarInformacao('Cidade', cidade));
    informacoes.appendChild(criarInformacao('Telefone', instituicao.telefone));
    informacoes.appendChild(criarInformacao('Horário', instituicao.horario));
    card.appendChild(informacoes);

    const rodape = criarElemento('div', 'instituicao-acoes');
    if (instituicao.latitude !== null && instituicao.longitude !== null) {
        const destino = Number(instituicao.latitude) + ',' + Number(instituicao.longitude);
        rodape.appendChild(criarBotao('Como chegar', 'https://www.google.com/maps/search/?api=1&query=' + destino, 'btn-primary', true));
    }
    if (instituicao.telefone) {
        const numero = String(instituicao.telefone).replace(/[^\d+]/g, '');
        if (numero) {
            rodape.appendChild(criarBotao('Ligar', 'tel:' + numero, 'btn-outline', false));
        }
    }
    if (instituicao.site) {
        const site = linkSeguro(instituicao.site);
        if (site) {
            rodape.appendChild(criarBotao('Site', site, 'btn-outline', true));
        }
    }
    if (instituicao.origem === 'plataforma' && instituicao.usuario_id) {
        rodape.appendChild(criarBotao('Ver perfil', 'usuario.php?id=' + encodeURIComponent(instituicao.usuario_id), 'btn-outline', false));
    }
    card.appendChild(rodape);

    return card;
}

function mostrarEstado(texto, classe) {
    estadoInstituicoes.textContent = texto;
    estadoInstituicoes.className = 'instituicoes-estado' + (classe ? ' ' + classe : '');
    estadoInstituicoes.hidden = false;
}

function renderizarInstituicoes(instituicoes) {
    listaInstituicoes.replaceChildren();
    if (!Array.isArray(instituicoes) || instituicoes.length === 0) {
        mostrarEstado('Nenhuma instituição encontrada para esse filtro.', 'vazio');
        return;
    }
    estadoInstituicoes.hidden = true;
    instituicoes.forEach(instituicao => listaInstituicoes.appendChild(criarCard(instituicao)));
}

async function carregarInstituicoes(tipo) {
    tipoAtual = tipo;
    const requisicao = ++requisicaoAtual;
    listaInstituicoes.replaceChildren();
    mostrarEstado('Carregando instituições...');
    const parametros = new URLSearchParams();
    if (tipo) {
        parametros.set('tipo', tipo);
    }
    if (localizacaoAtual) {
        parametros.set('lat', localizacaoAtual.lat);
        parametros.set('lon', localizacaoAtual.lon);
    }
    const consulta = parametros.toString();
    const url = '../actions/buscarInstituicoes.php' + (consulta ? '?' + consulta : '');
    try {
        const resposta = await fetch(url, { credentials: 'same-origin' });
        if (!resposta.ok) {
            throw new Error('HTTP ' + resposta.status);
        }
        const dados = await resposta.json();
        if (requisicao === requisicaoAtual) {
            renderizarInstituicoes(dados);
        }
    } catch (erro) {
        if (requisicao === requisicaoAtual) {
            mostrarEstado('Não foi possível carregar as instituições. Tente de novo em instantes.', 'erro');
        }
    }
}

document.querySelectorAll('input[name="tipo"]').forEach(opcao => {
    opcao.addEventListener('change', () => carregarInstituicoes(opcao.value));
});

botaoLocalizacao.addEventListener('click', () => {
    if (botaoLocalizacao.dataset.estado === 'ativo') {
        voltarAoCadastro();
    } else {
        usarLocalizacao();
    }
});

mostrarLocalizacao(localizacaoAtual ? 'ativo' : 'padrao');
carregarInstituicoes('');

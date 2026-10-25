function tokenCsrf() { const m=document.querySelector('meta[name="csrf-token"]'); return m ? m.content : ''; }
//maraca as notificações como lidas asssim que o usuário vê a página

document.addEventListener('DOMContentLoaded', () => {
    const lista = document.querySelector('.notificacoes-lista');
    if (!lista) return;

    fetch('../actions/buscarTodasNotificacoes.php')
        .then(resp => resp.json())
        .then(notificacoes => {
            lista.innerHTML = '';

            if (!Array.isArray(notificacoes) || notificacoes.length === 0) {
                lista.innerHTML = '<li class="vazio">Você ainda não tem nenhuma notificação.</li>';
                return;
            }

            notificacoes.forEach(notificacao => {
                const item = document.createElement('li');
                item.className = 'notificacao-item' + (notificacao.lida == 0 ? ' nao-lida' : '');

                // textContent, não innerHTML — a mensagem pode conter texto
                // vindo de outro usuário (ex: descrição de um post), então
                // evitamos o mesmo risco de XSS que já corrigimos no feed.
                const textoMensagem = document.createElement('span');
                textoMensagem.className = 'notificacao-mensagem';
                textoMensagem.textContent = notificacao.mensagem;

                const textoHorario = document.createElement('small');
                textoHorario.className = 'notificacao-horario';
                textoHorario.textContent = notificacao.horario;

                const conteudo = document.createElement('div');
                conteudo.className = 'notificacao-conteudo';
                conteudo.appendChild(textoMensagem);
                conteudo.appendChild(textoHorario);
                item.appendChild(conteudo);

                const remetenteId = parseInt(notificacao.remetente_id, 10);
                if (notificacao.chat_permitido === true && remetenteId > 0) {
                    const botaoChat = document.createElement('a');
                    botaoChat.className = 'notificacao-chat';
                    botaoChat.href = 'mensagens.php?id=' + encodeURIComponent(remetenteId);
                    botaoChat.textContent = 'Chat';
                    if (notificacao.remetente_nome) {
                        botaoChat.setAttribute('aria-label', 'Abrir chat com ' + notificacao.remetente_nome);
                    }
                    item.appendChild(botaoChat);
                }

                lista.appendChild(item);
            });

            // Marca tudo como lido agora que a pessoa está vendo a lista —
            // assim o contador do sininho zera ao sair desta página.
            fetch('../actions/marcar_notificacoes.php', { method: 'POST', headers: { 'X-CSRF-Token': tokenCsrf() } });
        })
        .catch(err => {
            lista.innerHTML = '<li class="erro">Não foi possível carregar as notificações.</li>';
            console.error('Erro ao buscar notificações:', err);
        });
});


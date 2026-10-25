<?php
// Rota ANTIGA de postagem, mantida só para não quebrar links/clientes antigos.
//
// Ela foi o motivo de uma falha: lia o "tipo" enviado pelo navegador e validava
// uploads só pela extensão. Agora toda a lógica (e as validações de segurança)
// vive em processar_postagem.php, que usa apenas o perfil da sessão.
// Quando tiver certeza de que nada chama esta rota, pode apagar este arquivo.
require __DIR__ . '/processar_postagem.php';

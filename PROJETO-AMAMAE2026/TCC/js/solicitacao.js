//abre o formulário de solicitação de doação usado pela mãe
function abrirSolicitacao(postId) {
    const campoPostId = document.getElementById('mae_post_id');
    const modal = document.getElementById('form-mae');
 
    if (campoPostId) campoPostId.value = postId;
    if (modal) modal.style.display = 'flex';
}

//abre o formulário em que o doador deseja doar a ong
function abrirDoacao(postId) {
    const campoPostId = document.getElementById('doador_post_id');
    const modal = document.getElementById('form-doador');
 
    if (campoPostId) campoPostId.value = postId;
    if (modal) modal.style.display = 'flex';
}

//Abre o formulário de recebimento (usado pela ONG a partir do botão
// "Quero Receber" em posts de oferta do doador).
function abrirRecebimento(postId) {
    const campoPostId = document.getElementById('ong_post_id');
    const modal = document.getElementById('form-ong');
 
    if (campoPostId) campoPostId.value = postId;
    if (modal) modal.style.display = 'flex';
}

function closeFormulario() {
    document.querySelectorAll('.formulario-overlay').forEach(overlay => {
        overlay.style.display = 'none';
    });
}
function tokenCsrf() { const m=document.querySelector('meta[name="csrf-token"]'); return m ? m.content : ''; }
document.addEventListener('DOMContentLoaded', () => {
    const infoTipo = document.getElementById('tipo-postagem-info');
    const hiddenTipo = document.getElementById('tipo-postagem-hidden'); //tipo de post(ong / doador)
    const subtipoWrapper = document.getElementById('subtipo-postagem-wrapper');
    const entregaWrapper = document.getElementById('entrega-wrapper');
    const validadeWrapper = document.getElementById('validade-wrapper');
    const categoriaSelect = document.getElementById('categoria-postagem');
 
    if (hiddenTipo && typeof usuarioTipo !== 'undefined') {
        hiddenTipo.value = usuarioTipo;
    }
 
    if (typeof usuarioTipo !== 'undefined' && usuarioTipo === 'ong') {
        // Só a ONG escolhe entre "tenho doações" e "preciso de doações".
        if (subtipoWrapper) subtipoWrapper.style.display = 'block';
        if (infoTipo) infoTipo.textContent = 'Publicando como ONG.';
    } else if (infoTipo) {
        infoTipo.textContent = 'Publicando como Doador — descreva o que você quer doar. Visível apenas para ONGs.';
    }

    if (entregaWrapper && typeof usuarioTipo !== 'undefined' && usuarioTipo === 'doador') {
        entregaWrapper.style.display = 'block';
        entregaWrapper.querySelectorAll('input[name="entrega"]').forEach(radio => {
            radio.required = true;
        });
    }

    if (categoriaSelect && validadeWrapper) {
        categoriaSelect.addEventListener('change', () => {
            const validade = validadeWrapper.querySelector('input[name="data_limite"]');
            if (categoriaSelect.value === 'Alimentos') {
                validadeWrapper.style.display = 'block';
            } else {
                validadeWrapper.style.display = 'none';
                if (validade) validade.value = '';
            }
        });
    }
});

//abre o formulario de nova postagem
function openNovaPostagem() {
    const modal = document.getElementById('form-nova-postagem');
    if (modal) modal.style.display = 'flex';
}
 
function closeNovaPostagem() {
    const modal = document.getElementById('form-nova-postagem');
    if (modal) modal.style.display = 'none';
}
 
function previewImages(input) {
    const preview = document.getElementById('imagesPreview');
    if (!preview) return;
    preview.innerHTML = '';
 
    Array.from(input.files).forEach(file => {
        if (!file.type.startsWith('image/')) return;
        const reader = new FileReader();
        reader.onload = e => {
            const img = document.createElement('img');
            img.src = e.target.result;
            img.className = 'preview-thumb';
            img.alt = "Imagem da doação";
            preview.appendChild(img);
        };
        reader.readAsDataURL(file);
    });
}

function enviarNovaPostagem(event) {
    console.log('FUNÇÃO enviarNovaPostagem FOI CHAMADA');
    event.preventDefault();

    event.preventDefault();
 
    const form = document.getElementById('formNovaPostagem');
    const formData = new FormData(form);
    const botaoSubmit = form.querySelector('button[type="submit"]');
 
    if (botaoSubmit) {
        botaoSubmit.disabled = true;
        botaoSubmit.textContent = 'Publicando...';
    }
 
    // console.log('Vou enviar para:', 'actions/processar_postagem.php');
    fetch('actions/processar_postagem.php', {
        method: 'POST',
        headers: { 'X-CSRF-Token': tokenCsrf() },
        body: formData
    })
        .then(resp => resp.json())
        .then(data => {
            if (data.success) {
                alert('Postagem criada com sucesso!');
                closeNovaPostagem();
                form.reset();
                document.getElementById('imagesPreview').innerHTML = '';
                // Recarrega o feed para exibir o novo post
                window.location.reload();
            } else {
                alert('Erro ao publicar: ' + data.message);
            }
        })
        .catch(err => {
            alert('Erro de conexão ao publicar. Tente novamente.');
            console.error(err);
        })
        .finally(() => {
            if (botaoSubmit) {
                botaoSubmit.disabled = false;
                botaoSubmit.textContent = 'Publicar';
            }
        });
}

function filtrarPorCategoria(valor) {
    if (valor === 'todas') {
        gerarPosts(posts);
        return;
    }

    const postsFiltrados = posts.filter(post => post.categoria === valor);
    gerarPosts(postsFiltrados);
}


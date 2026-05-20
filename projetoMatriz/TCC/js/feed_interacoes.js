function abrirFormularioMae(idForm, postId) {
    document.getElementById('mae_post_id').value = postId;
    const form = document.getElementById(idForm);
    form.style.display = 'flex';
    if (postId !== null) {

        const inputPost = formulario.querySelector('input[name=\"post_id\"]');

        if (inputPost) {
            inputPost.value = postId;
        }
    }
}
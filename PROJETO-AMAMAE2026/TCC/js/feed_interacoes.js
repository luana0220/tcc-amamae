//função que abre o formulário e preenche  valor do id do email/post
alert("funcionou");
function abrirFormulario(idFormulario, postId = null) {

    alert("funcionou");
    console.log(postId);

    const formulario = document.getElementById(idFormulario);

    formulario.style.display = 'flex';

    if (postId !== null) {

        const inputPost = formulario.querySelector('input[name="post_id"]');

        if (inputPost) {
            inputPost.value = postId;

            console.log(inputPost.value);
        }
    }
}
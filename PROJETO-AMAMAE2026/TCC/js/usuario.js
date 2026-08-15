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


   
 
    
    
//interação com o botão de mais opções
const btnMenu = document.getElementById("btn-mais");
const sidebar = document.getElementById("sidebar");

btnMenu.addEventListener("click", function () {
    sidebar.classList.toggle("escondida");
});
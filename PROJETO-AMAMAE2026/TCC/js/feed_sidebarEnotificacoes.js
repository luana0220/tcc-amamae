//interação com o botão de mais opções
const btnMenu = document.getElementById("btn-mais");
const sidebar = document.getElementById("sidebar");
const btnFecharSidebar = document.getElementById("sidebar-close");

btnMenu.addEventListener("click", function () {
    sidebar.classList.toggle("escondida");
});

btnFecharSidebar.addEventListener("click", function () {
    sidebar.classList.add("escondida");
});
<?php require_once __DIR__ . '/csrf.php';
 ?>


<style>
    .formulario-overlay {
        display: none;
    }
</style>
<form id="ongForm" action="actions/enviar_email_doador.php" method="POST" class="overlay">
    <?= csrf_campo() ?>
    <input type="hidden" name="post_id" id="ong_post_id">
    
    <div id="form-ong" class="formulario-overlay">
        <div class="formulario-content">
            <span class="fechar" onclick="closeFormulario()">✖</span>
            <h2>Solicitação de Doação</h2>

            <p class="item-do-post">Item: <strong id="ong_item_nome"></strong></p>

            <label>Quantidade:</label>
            <input type="number" name="quantidade" min="1" required>

            <label>Deseja que seu telefone apareça?</label>
            <label><input type="radio" name="resposta" value="sim"> Sim</label>
            <label><input type="radio" name="resposta" value="nao"> Não</label>

            <label>Mensagem para o doador</label>
            <textarea name="mensagem"></textarea>

            <button type="submit">Enviar solicitação de doação</button>
        </div>
    </div>
</form>
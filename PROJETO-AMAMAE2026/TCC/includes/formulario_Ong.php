

<style>
    .formulario-overlay {
        display: none;
    }
</style>
<form id="ongForm" action="actions/enviar_email_doador.php" method="POST" class="overlay">
    <input type="hidden" name="post_id" id="ong_post_id">
    
    <div id="form-ong" class="formulario-overlay">
        <div class="formulario-content">
            <span class="fechar" onclick="closeFormulario()">✖</span>
            <h2>Solicitação de Doação</h2>

            <label>Qual item você gostaria de solicitar?</label>
            <input type="text" name="item" required>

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
<?php require_once __DIR__ . '/csrf.php';
 ?>
<style>
    .formulario-overlay {
        display: none;
    }
</style>
<form id="doadorForm" action="actions/enviar_email_ong.php" method="POST" class="overlay">
    <?= csrf_campo() ?>
    <input type="hidden" name="post_id" id="doador_post_id">

    <div id="form-doador" class="formulario-overlay">
        <div class="formulario-content">
            <span class="fechar" onclick="closeFormulario()">✖</span>
            <h2>Formulário de Doação</h2>

            <p class="item-do-post">Item: <strong id="doador_item_nome"></strong></p>

            <label>Quantidade:</label>
            <input type="number" name="quantidade" min="1" required>

            <label>Você tem alguma observação (ex.: tamanho, cor, estado do item)?</label>
            <input type="text" name="observacoes">

            <label for="tipo">Você vai entregar ou a doação precisa ser recolhida? *</label>
            <select id="tipo" name="tipo" required>
                <option value="">Selecione</option>
                <option value="entregar">Vou entregar a doação</option>
                <option value="recolher">Ela precisa ser recolhida</option>
            </select>


            <label>Em quanto tempo você poderá entregar/doar?</label>
            <input type="date" name="tempo_entrega" required>

            <label>Deseja que seu telefone apareça?</label>
            <label><input type="radio" name="resposta" value="sim"> Sim</label>
            <label><input type="radio" name="resposta" value="nao"> Não</label>

            <label>Mensagem para a ONG</label>
            <textarea name="mensagem"></textarea>

            <button type="submit">Enviar aviso de doação</button>
        </div>
    </div>
</form>
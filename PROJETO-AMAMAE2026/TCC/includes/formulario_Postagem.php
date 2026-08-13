<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$tipo = $_SESSION['usuario_tipo'];
?>
<style>
    .formulario-overlay {
        display: none;
    }
</style>
<form class="formNovaPostagem" id="formNovaPostagem" onsubmit="enviarNovaPostagem(event)" enctype="multipart/form-data">
    <div id="form-nova-postagem" class="formulario-overlay">
        <div id="formulario-content">
            <span class="fechar" onclick="closeNovaPostagem()">x</span>
            <h2>O que você quer doar? </h2>

            <label>Descrição da doação *</label>
            <textarea name="descricao" id="descricao" placeholder="Descreva o que você precisa ou oferece..." required
                rows="4"></textarea>

            <label>Imagens </label>
            <div class="upload-area" id="uploadArea">
                <div class="upload-placeholder" onclick="document.getElementById('imagens').click()">
                    <p>Clique para adicionar imagens</p>
                    <span>Arraste ou clique para selecionar</span>
                </div>
                <input type="file" id="imagens" name="imagens[]" multiple accept="image/*" style="display: none;"
                    onchange="previewImages(this)">
            </div>

            <div class="images-preview" id="imagesPreview"></div>

            <!-- <label>Tipo de doação *</label> -->
            <!-- <select name="tipo" required>
                <option value="">Selecione o tipo</option>
                <option value="ong">Sou ONG - Preciso de doações</option>
                <option value="doador">Sou Doador - Quero doar</option>
            </select> -->
            <input type="hidden" name="tipo" id="tipo-postagem-hidden">
            <p class="tipo-postagem-info" id="tipo-postagem-info"></p>
            <?php //if ($tipo === 'ong'): ?>
                <div id="subtipo-postagem-wrapper" style="display:none;">
                    <label>O que você quer publicar? *</label>
                    <select name="subtipo" id="subtipo-postagem">
                        <option value="oferta">Tenho doações disponíveis</option>
                        <option value="necessidade">Preciso de doações</option>
                    </select>
                </div>
            <?//php endif; ?>

            <label>Categoria *</label>
            <select name="categoria" required>
                <option value="">Selecione a categoria</option>
                <option value="Alimentos">Alimentos</option>
                <option value="Roupas">Roupas</option>
                <option value="Brinquedos">Brinquedos</option>
                <option value="Higiene">Itens de Higiene</option>
                <option value="Eletronicos">Eletrônicos</option>
                <option value="Moveis">Móveis</option>
                <option value="Utensilios">Utensílios Domésticos</option>
                <option value="Outros">Outros</option>
            </select>

            <label>Quantidade necessária/disponível</label>
            <input type="number" name="quantidade" min="1" placeholder="Ex.: 10, 5, 1...">

            <label>Cidade *</label>
            <input type="text" name="cidade" placeholder="Ex.: São Paulo" required>

            <label>Estado *</label>
            <input type="text" name="estado" placeholder="Ex.: SP" required>

            <label>Data limite/entrega</label>
            <input type="date" name="data_limite">

            <label>Observações adicionais</label>
            <textarea name="observacoes" rows="3" placeholder="Ex.: Tamanho, cor, estado do item..."></textarea>

            <div class="form-buttons">
                <button type="submit">Publicar</button>
                <button type="button" onclick="closeNovaPostagem()">Cancelar</button>
            </div>
        </div>
    </div>
</form>
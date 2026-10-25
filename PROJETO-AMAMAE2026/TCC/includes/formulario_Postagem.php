<?php
require_once __DIR__ . '/csrf.php';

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
    <?= csrf_campo() ?>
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
            <select name="categoria" id="categoria-postagem" required>
                <option value="">Selecione a categoria</option>
                <?php foreach ($categorias as $categoriaPost): ?>
                    <option value="<?= htmlspecialchars($categoriaPost['nome']) ?>"><?= htmlspecialchars($categoriaPost['nome']) ?></option>
                <?php endforeach; ?>
            </select>

            <label>Quantidade necessária/disponível</label>
            <input type="number" name="quantidade" min="1" placeholder="Ex.: 10, 5, 1...">

            <div id="validade-wrapper" style="display:none;">
                <label>Data de validade</label>
                <input type="date" name="data_limite">
            </div>

            <label>Estado *</label>
            <select name="estado" required>
                <option value="">Selecione o estado</option>
                <option value="AC">AC</option>
                <option value="AL">AL</option>
                <option value="AP">AP</option>
                <option value="AM">AM</option>
                <option value="BA">BA</option>
                <option value="CE">CE</option>
                <option value="DF">DF</option>
                <option value="ES">ES</option>
                <option value="GO">GO</option>
                <option value="MA">MA</option>
                <option value="MT">MT</option>
                <option value="MS">MS</option>
                <option value="MG">MG</option>
                <option value="PA">PA</option>
                <option value="PB">PB</option>
                <option value="PR">PR</option>
                <option value="PE">PE</option>
                <option value="PI">PI</option>
                <option value="RJ">RJ</option>
                <option value="RN">RN</option>
                <option value="RS">RS</option>
                <option value="RO">RO</option>
                <option value="RR">RR</option>
                <option value="SC">SC</option>
                <option value="SP">SP</option>
                <option value="SE">SE</option>
                <option value="TO">TO</option>
            </select>

            <label>Cidade *</label>
            <input type="text" name="cidade" placeholder="Ex.: São Paulo" required>

            <label>Bairro *</label>
            <input type="text" name="bairro" placeholder="Ex.: Centro" required>

            <div id="entrega-wrapper" style="display:none;">
                <label>Entrega *</label>
                <label><input type="radio" name="entrega" value="consigo_entregar"> Consigo entregar</label>
                <label><input type="radio" name="entrega" value="preciso_que_busquem"> Preciso que busquem</label>
            </div>

            <label>Observações adicionais</label>
            <textarea name="observacoes" rows="3" placeholder="Ex.: Tamanho, cor, estado do item..."></textarea>

            <div class="form-buttons">
                <button type="submit">Publicar</button>
                <button type="button" onclick="closeNovaPostagem()">Cancelar</button>
            </div>
        </div>
    </div>
</form>
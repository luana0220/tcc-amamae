<form class="formNovaPostagem" id="formNovaPostagem" onsubmit="enviarNovaPostagem(event)" enctype="multipart/form-data">
    <div id="form-nova-postagem" class="formulario-overlay">
        <div id="formulario-content">
            <span class="fechar" onclick="closeNovaPostagem()">x</span>
            <h2>O que você quer doar?   </h2>

            <label>Descrição da doação *</label>
            <textarea name="descricao" id="descricao" placeholder="Descreva o que você precisa ou oferece..." required
                rows="4"></textarea>

            <label>Imagens </label>
            <div class="upload-area" id="uploadArea">
                <div class="upload-placeholder" onclick="document.getElementById('imagens').click()">
                    <p>Clique para adicionar imagens</p>
                    <span>Arraste ou clique para selecionar</span>
                </div>
                <input type="file" id="imagens" name="imagens[]" multiple accept="image/*" 
                    style="display: none;" onchange="previewImages(this)">
            </div>

            <div class="images-preview" id="imagesPreview"></div>

            <label>Tipo de doação *</label>
            <select name="tipo" required>
                <option value="">Selecione o tipo</option>
                <option value="ong">Sou ONG - Preciso de doações</option>
                <option value="doador">Sou Doador - Quero doar</option>
            </select>

            <label>Categoria *</label>
            <select name="categoria" required>
                <option value="">Selecione a categoria</option>
                <option value="alimentos">Alimentos</option>
                <option value="roupas">Roupas</option>
                <option value="brinquedos">Brinquedos</option>
                <option value="higiene">Itens de Higiene</option>
                <option value="eletronicos">Eletrônicos</option>
                <option value="moveis">Móveis</option>
                <option value="utensilios">Utensílios Domésticos</option>
                <option value="outros">Outros</option>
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
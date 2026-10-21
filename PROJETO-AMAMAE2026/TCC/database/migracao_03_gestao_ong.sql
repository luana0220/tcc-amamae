-- migracao_03_gestao_ong.sql · 2026-10-16 · depende da migracao_02_gestao_ong.sql
<<<<<<< HEAD
USE sistema_doacoes;
=======
>>>>>>> 151f67f9df773cd3c61903f5e795603eb36fd7e7

ALTER TABLE entregas DROP FOREIGN KEY fk_entrega_mae;
ALTER TABLE entregas ADD CONSTRAINT fk_entrega_mae FOREIGN KEY (mae_id) REFERENCES maes_atendidas (id) ON DELETE CASCADE;

ALTER TABLE entrega_itens DROP FOREIGN KEY fk_ei_item;
ALTER TABLE entrega_itens ADD CONSTRAINT fk_ei_item FOREIGN KEY (item_id) REFERENCES estoque_itens (id) ON DELETE CASCADE;

ALTER TABLE estoque_movimentacoes DROP FOREIGN KEY fk_mov_item;
ALTER TABLE estoque_movimentacoes ADD CONSTRAINT fk_mov_item FOREIGN KEY (item_id) REFERENCES estoque_itens (id) ON DELETE CASCADE;

ALTER TABLE mensagens DROP FOREIGN KEY mensagens_ibfk_1;
ALTER TABLE mensagens DROP FOREIGN KEY mensagens_ibfk_2;
ALTER TABLE mensagens
  ADD CONSTRAINT mensagens_ibfk_1 FOREIGN KEY (remetente_id) REFERENCES usuarios (id) ON DELETE CASCADE,
  ADD CONSTRAINT mensagens_ibfk_2 FOREIGN KEY (destinatario_id) REFERENCES usuarios (id) ON DELETE CASCADE;

ALTER TABLE maes_atendidas
  ADD COLUMN consentimento TINYINT(1) NOT NULL DEFAULT 0 AFTER situacao_vulnerabilidade,
  ADD COLUMN consentimento_em DATETIME DEFAULT NULL AFTER consentimento,
  ADD COLUMN anonimizada_em DATETIME DEFAULT NULL AFTER consentimento_em;

ALTER TABLE estoque_itens
  ADD COLUMN validade DATE DEFAULT NULL AFTER estoque_minimo,
  ADD KEY idx_item_validade (ong_id, validade);

CREATE TABLE ong_membros (
  id INT NOT NULL AUTO_INCREMENT,
  ong_id INT NOT NULL,
  usuario_id INT DEFAULT NULL,
  nome VARCHAR(150) NOT NULL,
  email VARCHAR(150) DEFAULT NULL,
  telefone VARCHAR(20) DEFAULT NULL,
  papel ENUM('admin','atendimento','voluntario') NOT NULL DEFAULT 'voluntario',
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_membro_ong (ong_id, ativo),
  UNIQUE KEY uq_membro_email (ong_id, email),
  CONSTRAINT fk_membro_ong FOREIGN KEY (ong_id) REFERENCES usuarios (id) ON DELETE CASCADE,
  CONSTRAINT fk_membro_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE atendimentos (
  id INT NOT NULL AUTO_INCREMENT,
  ong_id INT NOT NULL,
  mae_id INT NOT NULL,
  membro_id INT DEFAULT NULL,
  entrega_id INT DEFAULT NULL,
  data_atendimento DATE NOT NULL,
  tipo ENUM('triagem','entrega','visita','encaminhamento','outro') NOT NULL,
  descricao TEXT,
  criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_atend_mae (mae_id, data_atendimento),
  KEY idx_atend_ong (ong_id, data_atendimento),
  CONSTRAINT fk_atend_ong FOREIGN KEY (ong_id) REFERENCES usuarios (id) ON DELETE CASCADE,
  CONSTRAINT fk_atend_mae FOREIGN KEY (mae_id) REFERENCES maes_atendidas (id) ON DELETE CASCADE,
  CONSTRAINT fk_atend_membro FOREIGN KEY (membro_id) REFERENCES ong_membros (id) ON DELETE SET NULL,
  CONSTRAINT fk_atend_entrega FOREIGN KEY (entrega_id) REFERENCES entregas (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE VIEW v_estoque_vencendo AS
  SELECT id, ong_id, nome, quantidade_atual, validade, DATEDIFF(validade, CURDATE()) AS dias_para_vencer
  FROM estoque_itens
  WHERE ativo = 1 AND quantidade_atual > 0 AND validade IS NOT NULL
    AND validade <= CURDATE() + INTERVAL 30 DAY;

DELIMITER $$

CREATE TRIGGER trg_item_bi BEFORE INSERT ON estoque_itens FOR EACH ROW
BEGIN
  IF NEW.quantidade_atual <> 0 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Saldo inicial deve entrar por estoque_movimentacoes';
  END IF;
END$$

CREATE TRIGGER trg_item_bu BEFORE UPDATE ON estoque_itens FOR EACH ROW
BEGIN
  IF NEW.quantidade_atual <> OLD.quantidade_atual AND COALESCE(@amamae_mov, 0) <> 1 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'quantidade_atual so muda por estoque_movimentacoes';
  END IF;
END$$

CREATE TRIGGER trg_item_bd BEFORE DELETE ON estoque_itens FOR EACH ROW
BEGIN
  IF EXISTS (SELECT 1 FROM estoque_movimentacoes WHERE item_id = OLD.id) THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Item com historico: desative (ativo = 0)';
  END IF;
END$$

CREATE TRIGGER trg_mov_bi BEFORE INSERT ON estoque_movimentacoes FOR EACH ROW
BEGIN
  DECLARE v_ong INT DEFAULT NULL;
  DECLARE v_saldo INT DEFAULT 0;
  SELECT ong_id, quantidade_atual INTO v_ong, v_saldo FROM estoque_itens WHERE id = NEW.item_id FOR UPDATE;
  IF v_ong IS NULL OR v_ong <> NEW.ong_id THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Item nao pertence a ONG da movimentacao';
  END IF;
  IF NEW.tipo = 'saida' AND v_saldo < NEW.quantidade THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Estoque insuficiente';
  END IF;
END$$

CREATE TRIGGER trg_mov_ai AFTER INSERT ON estoque_movimentacoes FOR EACH ROW
BEGIN
  SET @amamae_mov = 1;
  UPDATE estoque_itens
    SET quantidade_atual = quantidade_atual + IF(NEW.tipo = 'entrada', NEW.quantidade, -NEW.quantidade)
    WHERE id = NEW.item_id;
  SET @amamae_mov = 0;
END$$

CREATE TRIGGER trg_mov_bu BEFORE UPDATE ON estoque_movimentacoes FOR EACH ROW
BEGIN
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Movimentacao nao se altera: lance um ajuste';
END$$

CREATE TRIGGER trg_mov_bd BEFORE DELETE ON estoque_movimentacoes FOR EACH ROW
BEGIN
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Movimentacao nao se apaga: lance um ajuste';
END$$

CREATE TRIGGER trg_ei_bi BEFORE INSERT ON entrega_itens FOR EACH ROW
BEGIN
  IF NOT EXISTS (
    SELECT 1 FROM entregas e JOIN estoque_itens i ON i.ong_id = e.ong_id
    WHERE e.id = NEW.entrega_id AND i.id = NEW.item_id
  ) THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Item nao pertence a ONG da entrega';
  END IF;
END$$

CREATE TRIGGER trg_ei_ai AFTER INSERT ON entrega_itens FOR EACH ROW
BEGIN
  INSERT INTO estoque_movimentacoes (item_id, ong_id, tipo, quantidade, origem, entrega_id)
    SELECT NEW.item_id, e.ong_id, 'saida', NEW.quantidade, 'entrega', NEW.entrega_id
    FROM entregas e WHERE e.id = NEW.entrega_id;
END$$

CREATE TRIGGER trg_ei_bu BEFORE UPDATE ON entrega_itens FOR EACH ROW
BEGIN
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Item de entrega nao se altera: lance um ajuste';
END$$

CREATE TRIGGER trg_ei_bd BEFORE DELETE ON entrega_itens FOR EACH ROW
BEGIN
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Item de entrega nao se apaga: lance um ajuste';
END$$

CREATE TRIGGER trg_entrega_bd BEFORE DELETE ON entregas FOR EACH ROW
BEGIN
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Entrega nao se apaga: historico da mae';
END$$

CREATE TRIGGER trg_mae_bd BEFORE DELETE ON maes_atendidas FOR EACH ROW
BEGIN
  IF EXISTS (SELECT 1 FROM entregas WHERE mae_id = OLD.id)
     OR EXISTS (SELECT 1 FROM atendimentos WHERE mae_id = OLD.id) THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Mae com historico: anonimize (anonimizada_em = NOW())';
  END IF;
END$$

CREATE TRIGGER trg_mae_bu BEFORE UPDATE ON maes_atendidas FOR EACH ROW
BEGIN
  IF OLD.anonimizada_em IS NOT NULL THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Mae anonimizada nao se altera';
  END IF;
  IF NEW.anonimizada_em IS NOT NULL THEN
    SET NEW.nome = 'Anonimizada',
        NEW.telefone = NULL,
        NEW.endereco = NULL,
        NEW.renda_familiar = NULL,
        NEW.beneficio_social = NULL,
        NEW.situacao_vulnerabilidade = NULL,
        NEW.ativa = 0;
  END IF;
END$$

CREATE TRIGGER trg_mae_au AFTER UPDATE ON maes_atendidas FOR EACH ROW
BEGIN
  IF OLD.anonimizada_em IS NULL AND NEW.anonimizada_em IS NOT NULL THEN
    UPDATE atendimentos SET descricao = NULL WHERE mae_id = NEW.id;
  END IF;
END$$

DELIMITER ;

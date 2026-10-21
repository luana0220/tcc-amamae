-- migracao_02_gestao_ong.sql · 2026-10-16 · depende só do sistema_doacoes.sql
<<<<<<< HEAD
USE sistema_doacoes;
=======
>>>>>>> 151f67f9df773cd3c61903f5e795603eb36fd7e7

CREATE TABLE maes_atendidas (
  id INT NOT NULL AUTO_INCREMENT,
  ong_id INT NOT NULL,
  nome VARCHAR(150) NOT NULL,
  telefone VARCHAR(20) DEFAULT NULL,
  endereco VARCHAR(255) DEFAULT NULL,
  cidade VARCHAR(100) DEFAULT NULL,
  estado VARCHAR(50) DEFAULT NULL,
  renda_familiar DECIMAL(10,2) DEFAULT NULL,
  num_dependentes TINYINT UNSIGNED DEFAULT NULL,
  tipo_moradia VARCHAR(50) DEFAULT NULL,
  beneficio_social VARCHAR(150) DEFAULT NULL,
  situacao_vulnerabilidade TEXT,
  ativa TINYINT(1) NOT NULL DEFAULT 1,
  criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_mae_ong (ong_id),
  CONSTRAINT fk_mae_ong FOREIGN KEY (ong_id) REFERENCES usuarios (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE estoque_itens (
  id INT NOT NULL AUTO_INCREMENT,
  ong_id INT NOT NULL,
  nome VARCHAR(150) NOT NULL,
  categoria_id INT DEFAULT NULL,
  quantidade_atual INT NOT NULL DEFAULT 0,
  estoque_minimo INT NOT NULL DEFAULT 5,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_item_ong (ong_id, nome),
  CONSTRAINT chk_estoque_qtd CHECK (quantidade_atual >= 0),
  CONSTRAINT fk_item_ong FOREIGN KEY (ong_id) REFERENCES usuarios (id) ON DELETE CASCADE,
  CONSTRAINT fk_item_categoria FOREIGN KEY (categoria_id) REFERENCES categorias_doacoes (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE entregas (
  id INT NOT NULL AUTO_INCREMENT,
  ong_id INT NOT NULL,
  mae_id INT NOT NULL,
  data_entrega DATE NOT NULL,
  observacoes TEXT,
  criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_entrega_mae (mae_id, data_entrega),
  CONSTRAINT fk_entrega_ong FOREIGN KEY (ong_id) REFERENCES usuarios (id) ON DELETE CASCADE,
  CONSTRAINT fk_entrega_mae FOREIGN KEY (mae_id) REFERENCES maes_atendidas (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE entrega_itens (
  id INT NOT NULL AUTO_INCREMENT,
  entrega_id INT NOT NULL,
  item_id INT NOT NULL,
  quantidade INT NOT NULL,
  PRIMARY KEY (id),
  CONSTRAINT chk_entrega_qtd CHECK (quantidade > 0),
  CONSTRAINT fk_ei_entrega FOREIGN KEY (entrega_id) REFERENCES entregas (id) ON DELETE CASCADE,
  CONSTRAINT fk_ei_item FOREIGN KEY (item_id) REFERENCES estoque_itens (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE estoque_movimentacoes (
  id INT NOT NULL AUTO_INCREMENT,
  item_id INT NOT NULL,
  ong_id INT NOT NULL,
  tipo ENUM('entrada','saida') NOT NULL,
  quantidade INT NOT NULL,
  origem ENUM('doacao_plataforma','doacao_direta','entrega','ajuste') NOT NULL,
  doacao_id INT DEFAULT NULL,
  entrega_id INT DEFAULT NULL,
  observacao VARCHAR(255) DEFAULT NULL,
  criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_mov_item (item_id, criado_em),
  KEY idx_mov_ong_data (ong_id, criado_em),
  CONSTRAINT chk_mov_qtd CHECK (quantidade > 0),
  CONSTRAINT fk_mov_item FOREIGN KEY (item_id) REFERENCES estoque_itens (id) ON DELETE RESTRICT,
  CONSTRAINT fk_mov_ong FOREIGN KEY (ong_id) REFERENCES usuarios (id) ON DELETE CASCADE,
  CONSTRAINT fk_mov_doacao FOREIGN KEY (doacao_id) REFERENCES doacoes (id) ON DELETE SET NULL,
  CONSTRAINT fk_mov_entrega FOREIGN KEY (entrega_id) REFERENCES entregas (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE VIEW v_estoque_baixo AS
  SELECT id, ong_id, nome, quantidade_atual, estoque_minimo
  FROM estoque_itens
  WHERE ativo = 1 AND quantidade_atual < estoque_minimo;

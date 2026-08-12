CREATE DATABASE IF NOT EXISTS sistema_doacoes CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE sistema_doacoes;
 
-- ---------------------------------------------------------------------
-- usuarios
-- ---------------------------------------------------------------------
CREATE TABLE usuarios (
  id INT NOT NULL AUTO_INCREMENT,
  email VARCHAR(150) NOT NULL,
  cpf CHAR(11) DEFAULT NULL,
  cnpj CHAR(14) DEFAULT NULL,
  senha VARCHAR(255) NOT NULL,
  tipo ENUM('doador','mae','ong') NOT NULL,
  responsavel VARCHAR(150) DEFAULT NULL,
  estado VARCHAR(100) DEFAULT NULL,
  cidade VARCHAR(100) DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
 
-- ---------------------------------------------------------------------
-- perfis
-- ---------------------------------------------------------------------
CREATE TABLE perfis (
  id INT NOT NULL AUTO_INCREMENT,
  usuario_id INT NOT NULL,
  nome VARCHAR(150) DEFAULT NULL,
  telefone VARCHAR(20) DEFAULT NULL,
  cidade VARCHAR(100) DEFAULT NULL,
  estado VARCHAR(50) DEFAULT NULL,
  foto_perfil VARCHAR(255) DEFAULT NULL,
  descricao TEXT,
  latitude DECIMAL(10,8) DEFAULT NULL,
  longitude DECIMAL(11,8) DEFAULT NULL,
  PRIMARY KEY (id),
  KEY usuario_id (usuario_id),
  CONSTRAINT perfis_ibfk_1 FOREIGN KEY (usuario_id) REFERENCES usuarios (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
 
-- ---------------------------------------------------------------------
-- categorias_doacoes (faltava nos arquivos antigos — o feed.php depende dela)
-- ---------------------------------------------------------------------
CREATE TABLE categorias_doacoes (
  id INT NOT NULL AUTO_INCREMENT,
  nome VARCHAR(50) NOT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
 
INSERT INTO categorias_doacoes (nome) VALUES
  ('Alimentos'), ('Roupas'), ('Brinquedos'), ('Itens de Higiene'),
  ('Eletrônicos'), ('Móveis'), ('Utensílios Domésticos'), ('Outros');
 
-- ---------------------------------------------------------------------
-- posts
-- ---------------------------------------------------------------------
CREATE TABLE posts (
  id INT NOT NULL AUTO_INCREMENT,
  usuario_id INT NOT NULL,
  descricao TEXT NOT NULL,
  criado_em TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  categoria VARCHAR(50) DEFAULT NULL,
  quantidade INT DEFAULT NULL,
  cidade VARCHAR(100) DEFAULT NULL,
  estado VARCHAR(50) DEFAULT NULL,
  latitude DECIMAL(10,8) DEFAULT NULL,
  longitude DECIMAL(11,8) DEFAULT NULL,
  data_limite DATE DEFAULT NULL,
  observacoes TEXT,
  tipo VARCHAR(50) NOT NULL COMMENT 'doador ou ong: quem publicou o post',
  subtipo ENUM('oferta','necessidade') NOT NULL DEFAULT 'oferta'
    COMMENT 'oferta = tenho doação disponível; necessidade = preciso de doação (só ONG usa necessidade)',
  PRIMARY KEY (id),
  KEY usuario_id (usuario_id),
  CONSTRAINT posts_ibfk_1 FOREIGN KEY (usuario_id) REFERENCES usuarios (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
 
-- ---------------------------------------------------------------------
-- postagem_imagens
-- ---------------------------------------------------------------------
CREATE TABLE postagem_imagens (
  id INT NOT NULL AUTO_INCREMENT,
  postagem_id INT NOT NULL,
  caminho_imagem VARCHAR(255) NOT NULL,
  ordem INT DEFAULT 0,
  data_upload DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY postagem_id (postagem_id),
  CONSTRAINT postagem_imagens_ibfk_1 FOREIGN KEY (postagem_id) REFERENCES posts (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
 
-- ---------------------------------------------------------------------
-- solicitacoes — pedido feito em cima de um post.
-- 'mae' foi adicionado ao enum: no fluxo atual, quem publica é doador/ong
-- e quem solicita é a mãe (o enum antigo só previa 'ong'/'doador').
-- ---------------------------------------------------------------------
CREATE TABLE solicitacoes (
  id INT NOT NULL AUTO_INCREMENT,
  post_id INT NOT NULL,
  usuario_id INT NOT NULL,
  tipo ENUM('ong','doador','mae') NOT NULL,
  dados TEXT NOT NULL COMMENT 'JSON com item, quantidade, mensagem, etc.',
  status ENUM('pendente','aceita','recusada','concluida') NOT NULL DEFAULT 'pendente',
  data_solicitacao DATETIME NOT NULL,
  PRIMARY KEY (id),
  KEY post_id (post_id),
  KEY usuario_id (usuario_id),
  CONSTRAINT solicitacoes_ibfk_1 FOREIGN KEY (post_id) REFERENCES posts (id) ON DELETE CASCADE,
  CONSTRAINT solicitacoes_ibfk_2 FOREIGN KEY (usuario_id) REFERENCES usuarios (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
 
-- ---------------------------------------------------------------------
-- doacoes — registro da doação já confirmada/entregue (histórico real,
-- diferente de solicitacoes, que é só o pedido inicial).
-- ---------------------------------------------------------------------
CREATE TABLE doacoes (
  id INT NOT NULL AUTO_INCREMENT,
  doador_id INT NOT NULL,
  ong_id INT DEFAULT NULL,
  post_id INT NOT NULL,
  itens_doacao VARCHAR(255) DEFAULT NULL,
  quantidade INT DEFAULT NULL,
  observacoes TEXT,
  tipo VARCHAR(50) DEFAULT NULL,
  data_limite DATE DEFAULT NULL,
  status ENUM('pendente','confirmada','entregue','cancelada') NOT NULL DEFAULT 'pendente',
  criado_em TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY doador_id (doador_id),
  KEY ong_id (ong_id),
  KEY post_id (post_id),
  CONSTRAINT doacoes_ibfk_1 FOREIGN KEY (doador_id) REFERENCES usuarios (id) ON DELETE CASCADE,
  CONSTRAINT doacoes_ibfk_2 FOREIGN KEY (ong_id) REFERENCES usuarios (id) ON DELETE SET NULL,
  CONSTRAINT doacoes_ibfk_3 FOREIGN KEY (post_id) REFERENCES posts (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
 
-- ---------------------------------------------------------------------
-- mensagens
-- ---------------------------------------------------------------------
CREATE TABLE mensagens (
  id INT NOT NULL AUTO_INCREMENT,
  remetente_id INT NOT NULL,
  destinatario_id INT NOT NULL,
  mensagem TEXT NOT NULL,
  data_envio TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  lida TINYINT(1) DEFAULT 0,
  PRIMARY KEY (id),
  KEY remetente_id (remetente_id),
  KEY destinatario_id (destinatario_id),
  CONSTRAINT mensagens_ibfk_1 FOREIGN KEY (remetente_id) REFERENCES usuarios (id),
  CONSTRAINT mensagens_ibfk_2 FOREIGN KEY (destinatario_id) REFERENCES usuarios (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
 
-- ---------------------------------------------------------------------
-- notificacoes
-- ---------------------------------------------------------------------
CREATE TABLE notificacoes (
  id INT NOT NULL AUTO_INCREMENT,
  usuario_id INT NOT NULL,
  mensagem TEXT NOT NULL,
  lida TINYINT(1) DEFAULT 0,
  data_criacao TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY usuario_id (usuario_id),
  CONSTRAINT notificacoes_ibfk_1 FOREIGN KEY (usuario_id) REFERENCES usuarios (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
 
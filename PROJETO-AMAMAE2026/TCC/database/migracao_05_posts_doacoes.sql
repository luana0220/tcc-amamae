USE sistema_doacoes;

ALTER TABLE posts
  ADD COLUMN IF NOT EXISTS bairro VARCHAR(100) NULL AFTER cidade,
  ADD COLUMN IF NOT EXISTS entrega ENUM('consigo_entregar','preciso_que_busquem') NULL AFTER quantidade;

UPDATE posts SET categoria = 'Itens de Higiene' WHERE categoria = 'Higiene';
UPDATE posts SET categoria = 'Eletrônicos' WHERE categoria = 'Eletronicos';
UPDATE posts SET categoria = 'Móveis' WHERE categoria = 'Moveis';
UPDATE posts SET categoria = 'Utensílios Domésticos' WHERE categoria = 'Utensilios';

ALTER TABLE doacoes
  MODIFY status ENUM('pendente','confirmada','entregue','cancelada','nao_realizada') NOT NULL DEFAULT 'pendente',
  ADD COLUMN IF NOT EXISTS data_confirmacao DATETIME NULL AFTER status,
  ADD COLUMN IF NOT EXISTS origem ENUM('doador','ong') NOT NULL DEFAULT 'doador' AFTER post_id;

UPDATE solicitacoes s JOIN usuarios u ON u.id = s.usuario_id SET s.tipo = u.tipo;

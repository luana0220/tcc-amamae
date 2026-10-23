USE sistema_doacoes;

CREATE TABLE instituicoes_apoio (
  id INT AUTO_INCREMENT PRIMARY KEY,
  tipo ENUM('creche','ong','cras','escola') NOT NULL,
  nome VARCHAR(150) NOT NULL,
  descricao TEXT NULL,
  endereco VARCHAR(255) NOT NULL,
  bairro VARCHAR(100) NULL,
  cidade VARCHAR(100) NOT NULL,
  estado CHAR(2) NOT NULL,
  telefone VARCHAR(20) NULL,
  horario VARCHAR(120) NULL,
  site VARCHAR(255) NULL,
  latitude DECIMAL(10,8) NOT NULL,
  longitude DECIMAL(11,8) NOT NULL,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  criado_em TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO instituicoes_apoio (tipo, nome, descricao, endereco, bairro, cidade, estado, telefone, horario, site, latitude, longitude) VALUES
('cras', 'CRAS Independência', 'Unidade pública de assistência social da regional Barreiro. Faz Cadastro Único, orienta sobre Bolsa Família e benefícios e acompanha famílias com gestantes e crianças pequenas.', 'Rua Maria Antonieta Ferreira, 151', 'Independência', 'Belo Horizonte', 'MG', '(31) 3277-5977', 'Segunda a sexta, 8h às 18h', 'https://prefeitura.pbh.gov.br/assistencia-social/equipamentos/cras', -20.00100000, -44.01600000),
('cras', 'CRAS Apolônia', 'Unidade pública de assistência social da regional Venda Nova. Faz Cadastro Único, orienta sobre Bolsa Família e benefícios e acompanha famílias com gestantes e crianças pequenas.', 'Rua Visconde de Itaboraí, 304', 'Jardim Leblon', 'Belo Horizonte', 'MG', '(31) 3277-1816', 'Segunda a sexta, 8h às 18h', 'https://prefeitura.pbh.gov.br/assistencia-social/equipamentos/cras', -19.82250000, -43.96900000),
('cras', 'CRAS Mantiqueira', 'Unidade pública de assistência social da regional Venda Nova. Faz Cadastro Único, orienta sobre Bolsa Família e benefícios e acompanha famílias com gestantes e crianças pequenas.', 'Rua Luzia Salomão, 300', 'Mantiqueira', 'Belo Horizonte', 'MG', '(31) 3277-1895', 'Segunda a sexta, 8h às 18h', 'https://prefeitura.pbh.gov.br/assistencia-social/equipamentos/cras', -19.78800000, -43.96600000),
('cras', 'CRAS Vila Fátima', 'Unidade pública de assistência social da regional Centro-Sul. Faz Cadastro Único, orienta sobre Bolsa Família e benefícios e acompanha famílias com gestantes e crianças pequenas.', 'Rua Dona Benta, 145', 'Vila Fátima', 'Belo Horizonte', 'MG', '(31) 3277-9913', 'Segunda a sexta, 8h às 18h', 'https://prefeitura.pbh.gov.br/assistencia-social/equipamentos/cras', -19.94200000, -43.91800000),
('creche', 'EMEI Pompéia', 'Escola Municipal de Educação Infantil da rede de Belo Horizonte, com turmas de creche para bebês e crianças pequenas. Vagas pelo cadastro escolar da Prefeitura.', 'Rua Belém, 1800', 'Pompéia', 'Belo Horizonte', 'MG', NULL, NULL, NULL, -19.92350000, -43.91000000),
('creche', 'EMEI Gameleira', 'Escola Municipal de Educação Infantil da rede de Belo Horizonte, com turmas de creche para bebês e crianças pequenas. Vagas pelo cadastro escolar da Prefeitura.', 'Avenida Amazonas, 5855', 'Gameleira', 'Belo Horizonte', 'MG', NULL, NULL, NULL, -19.93800000, -43.99500000),
('escola', 'EMEI Barreiro', 'Escola Municipal de Educação Infantil da rede de Belo Horizonte, com pré-escola para crianças de 4 e 5 anos. Vagas pelo cadastro escolar da Prefeitura.', 'Rua São Paulo da Cruz, 65', 'Barreiro', 'Belo Horizonte', 'MG', '(31) 3246-2121', NULL, NULL, -19.97650000, -44.02250000),
('escola', 'EMEI Venda Nova', 'Escola Municipal de Educação Infantil da rede de Belo Horizonte, com pré-escola para crianças de 4 e 5 anos. Vagas pelo cadastro escolar da Prefeitura.', 'Rua Doutor Álvaro Camargos, 200', 'São João Batista', 'Belo Horizonte', 'MG', NULL, NULL, NULL, -19.81400000, -43.95600000),
('ong', 'Colmeia', 'Entidade fundada em 1954 que acolhe adolescentes gestantes ou mães com seus recém-nascidos, residentes em Belo Horizonte.', 'Rua Gastão Bráulio dos Santos', 'Nova Gameleira', 'Belo Horizonte', 'MG', NULL, NULL, NULL, -19.94450000, -43.99350000),
('cras', 'CRAS Petrolândia', 'Unidade pública de assistência social de Contagem. Faz Cadastro Único, orienta sobre Bolsa Família e benefícios e acompanha famílias com gestantes e crianças pequenas.', 'Rua Querosene, 30', 'Petrolândia', 'Contagem', 'MG', '(31) 3397-6381', 'Segunda a sexta, 8h às 17h', 'https://portal.contagem.mg.gov.br/cras', -19.97900000, -44.08200000),
('cras', 'CRAS Nacional', 'Unidade pública de assistência social de Contagem. Faz Cadastro Único, orienta sobre Bolsa Família e benefícios e acompanha famílias com gestantes e crianças pequenas.', 'Rua Felipe dos Santos, 577', 'Nacional', 'Contagem', 'MG', '(31) 3913-9097', 'Segunda a sexta, 8h às 17h', 'https://portal.contagem.mg.gov.br/cras', -19.89350000, -44.06000000),
('cras', 'CRAS Eldorado', 'Unidade pública de assistência social de Contagem. Faz Cadastro Único, orienta sobre Bolsa Família e benefícios e acompanha famílias com gestantes e crianças pequenas.', 'Rua Buganville, 52', 'Eldorado', 'Contagem', 'MG', '(31) 3911-6774', 'Segunda a sexta, 8h às 17h', 'https://portal.contagem.mg.gov.br/cras', -19.93900000, -44.02000000),
('cras', 'CRAS Sede', 'Unidade pública de assistência social de Contagem. Faz Cadastro Único, orienta sobre Bolsa Família e benefícios e acompanha famílias com gestantes e crianças pequenas.', 'Rua Joaquim José, 128', 'Fonte Grande', 'Contagem', 'MG', '(31) 3352-5361', 'Segunda a sexta, 8h às 17h', 'https://portal.contagem.mg.gov.br/cras', -19.91400000, -44.08700000),
('creche', 'CEMEI Jardim Eldorado', 'Centro Municipal de Educação Infantil de Contagem, com turmas de creche para bebês e crianças pequenas.', 'Rua Canafístula, 102', 'Eldorado', 'Contagem', 'MG', NULL, NULL, NULL, -19.94500000, -44.03000000),
('escola', 'CEMEI Eustáquio Júnio Matosinhos', 'Centro Municipal de Educação Infantil de Contagem, com turmas de pré-escola para crianças de 4 e 5 anos.', 'Rua Metano, 150', 'Petrolândia', 'Contagem', 'MG', '(31) 3352-5209', NULL, NULL, -19.97800000, -44.08400000),
('ong', 'Casa de Apoio à Criança Carente de Contagem', 'Organização sem fins lucrativos fundada em 1994 que atende crianças e famílias com ações de educação, saúde e qualidade de vida.', 'Rua das Paineiras, 1448', 'Eldorado', 'Contagem', 'MG', '(31) 3395-3524', NULL, 'https://casadeapoio.org.br', -19.94000000, -44.02800000),
('ong', 'ONG Abraçar Filhas de Maria', 'Atende famílias em situação de vulnerabilidade social e econômica, com ações para crianças, adolescentes, adultos e idosos.', 'Rua Carlos Vitoriano de Sá, 64', 'Bela Vista', 'Contagem', 'MG', NULL, NULL, 'https://ongafm.wixsite.com/my-site-1', -19.92700000, -44.05700000),
('cras', 'CRAS Alterosas II', 'Unidade pública de assistência social de Betim. Faz Cadastro Único, orienta sobre Bolsa Família e benefícios e acompanha famílias com gestantes e crianças pequenas.', 'Rua Jamour, 81', 'Jardim das Alterosas', 'Betim', 'MG', '(31) 3592-3823', NULL, 'https://www.betim.mg.gov.br/portal/secretarias-paginas/254/psb--cras/', -19.95300000, -44.13800000),
('cras', 'CRAS Citrolândia', 'Unidade pública de assistência social de Betim. Faz Cadastro Único, orienta sobre Bolsa Família e benefícios e acompanha famílias com gestantes e crianças pequenas.', 'Rua Aracaju, 146', 'Várzea', 'Betim', 'MG', '(31) 3596-1896', NULL, 'https://www.betim.mg.gov.br/portal/secretarias-paginas/254/psb--cras/', -20.02700000, -44.22300000),
('cras', 'CRAS Vianópolis', 'Unidade pública de assistência social de Betim. Faz Cadastro Único, orienta sobre Bolsa Família e benefícios e acompanha famílias com gestantes e crianças pequenas.', 'Rua Araxá, 450', 'Marimbá', 'Betim', 'MG', NULL, NULL, 'https://www.betim.mg.gov.br/portal/secretarias-paginas/254/psb--cras/', -19.90900000, -44.21300000),
('creche', 'Centro Infantil Municipal Dom Bosco', 'Unidade municipal de educação infantil de Betim, com turmas de creche para bebês e crianças pequenas.', 'Rua Itaim, 200', 'Dom Bosco', 'Betim', 'MG', NULL, NULL, NULL, -19.96000000, -44.17000000),
('escola', 'Centro Infantil Municipal Santa Inês', 'Unidade municipal de educação infantil de Betim, com turmas de pré-escola para crianças de 4 e 5 anos.', 'Rua Ferroviária, 220', 'Santa Inês', 'Betim', 'MG', NULL, NULL, NULL, -19.97000000, -44.19500000),
('cras', 'CRAS General Carneiro', 'Unidade pública de assistência social de Sabará. Faz Cadastro Único, orienta sobre Bolsa Família e benefícios e acompanha famílias com gestantes e crianças pequenas.', 'Rua Heliodora, 256', 'Nossa Senhora da Conceição', 'Sabará', 'MG', NULL, NULL, NULL, -19.88000000, -43.86500000),
('creche', 'CEI Mário Guerra', 'Centro de Educação Infantil da Prefeitura de Sabará para crianças de 0 a 2 anos e 11 meses.', 'Avenida Amália, 252', 'Nova Vista', 'Sabará', 'MG', NULL, NULL, NULL, -19.87200000, -43.83000000),
('creche', 'Creche Lar de Maria', 'Creche filantrópica conveniada à Prefeitura de Sabará, com atendimento a crianças pequenas.', 'Rua José Magalhães Barbosa, 301', 'Centro', 'Sabará', 'MG', '(31) 3671-5461', NULL, NULL, -19.88650000, -43.80700000),
('escola', 'Centro Infantil Malta Brasil', 'Centro de educação infantil conveniado à Prefeitura de Sabará, com pré-escola para crianças de 4 e 5 anos.', 'Rua Floralia, 49', 'Nossa Senhora de Fátima', 'Sabará', 'MG', NULL, NULL, NULL, -19.89500000, -43.82000000),
('cras', 'CRAS Primavera', 'Unidade pública de assistência social de Ribeirão das Neves, na região de Justinópolis. Faz Cadastro Único e acompanha famílias com gestantes e crianças pequenas.', 'Rua Condé de Monte Cristo, 433', 'Flamengo', 'Ribeirão das Neves', 'MG', NULL, NULL, NULL, -19.76000000, -44.00500000),
('cras', 'CRAS Luar', 'Unidade pública de assistência social de Ribeirão das Neves, na região de Justinópolis. Faz Cadastro Único e acompanha famílias com gestantes e crianças pequenas.', 'Rua Corcovado, 16', 'Granjas Primavera', 'Ribeirão das Neves', 'MG', NULL, NULL, NULL, -19.76800000, -44.00000000),
('creche', 'Creche Comunitária Vida Nova do Bairro Kátia', 'Creche comunitária que atende crianças pequenas de famílias do bairro Kátia e arredores.', 'Rua Cleide Aparecida dos Reis, 264', 'Kátia', 'Ribeirão das Neves', 'MG', '(31) 3638-9031', NULL, NULL, -19.77000000, -44.07500000),
('cras', 'CRAS Norte', 'Unidade pública de assistência social de Nova Lima. Faz Cadastro Único, orienta sobre benefícios e acompanha famílias com gestantes e crianças pequenas.', 'Rua Tamandaré, 458', 'Cabeceiras', 'Nova Lima', 'MG', NULL, NULL, 'https://www.novalima.mg.gov.br', -19.96900000, -43.85300000),
('cras', 'CRAS Centro', 'Unidade pública de assistência social de Nova Lima. Faz Cadastro Único, orienta sobre benefícios e acompanha famílias com gestantes e crianças pequenas.', 'Rua Domingos Rodrigues, 199', 'Centro', 'Nova Lima', 'MG', NULL, NULL, 'https://www.novalima.mg.gov.br', -19.98600000, -43.84700000),
('creche', 'Creche Menino Jesus', 'Creche pública municipal de Nova Lima, com atendimento diurno a crianças pequenas.', 'Avenida Professor Aldo Zanini, 440', 'Quintas', 'Nova Lima', 'MG', NULL, NULL, NULL, -19.97800000, -43.84000000);

ALTER TABLE notificacoes
  ADD COLUMN remetente_id INT NULL AFTER usuario_id,
  ADD COLUMN solicitacao_id INT NULL AFTER remetente_id,
  ADD KEY remetente_id (remetente_id),
  ADD CONSTRAINT notificacoes_ibfk_2 FOREIGN KEY (remetente_id) REFERENCES usuarios(id) ON DELETE SET NULL,
  ADD CONSTRAINT notificacoes_ibfk_3 FOREIGN KEY (solicitacao_id) REFERENCES solicitacoes(id) ON DELETE SET NULL;

UPDATE notificacoes n
JOIN solicitacoes s ON s.data_solicitacao = n.data_criacao
JOIN posts p ON p.id = s.post_id AND p.usuario_id = n.usuario_id
SET n.remetente_id = s.usuario_id, n.solicitacao_id = s.id
WHERE n.remetente_id IS NULL;

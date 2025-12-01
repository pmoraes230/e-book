CREATE DATABASE IF NOT EXISTS `loja_ebook`
DEFAULT CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

USE `loja_ebook`;

-- Tabela USUARIOS (criar PRIMEIRO)
DROP TABLE IF EXISTS `usuarios`;
CREATE TABLE `usuarios` (
  `id_usuario` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `email` varchar(120) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `data_cadastro` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_usuario`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

ALTER TABLE `usuarios` 
ADD COLUMN `tipo` ENUM('cliente', 'admin') DEFAULT 'cliente' AFTER `senha`;

INSERT INTO `usuarios` (`nome`, `email`, `senha`, `tipo`) 
VALUES ('Admin Master', 'admin@ebooks.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
-- SENHA: password

SELECT * FROM usuarios;

-- Tabela CATEGORIAS
DROP TABLE IF EXISTS `categorias`;
CREATE TABLE `categorias` (
  `id_categoria` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  PRIMARY KEY (`id_categoria`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Tabela LIVROS
DROP TABLE IF EXISTS `livros`;
CREATE TABLE `livros` (
  `id_livro` int NOT NULL AUTO_INCREMENT,
  `titulo` varchar(200) NOT NULL,
  `autor` varchar(150) NOT NULL,
  `descricao` text,
  `preco` decimal(10,2) NOT NULL,
  `imagem` varchar(300) DEFAULT NULL,
  `id_categoria` int NOT NULL,
  PRIMARY KEY (`id_livro`),
  KEY `id_categoria` (`id_categoria`),
  CONSTRAINT `livros_ibfk_1` FOREIGN KEY (`id_categoria`) REFERENCES `categorias` (`id_categoria`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

SELECT * FROM livros;

-- Tabela PAGAMENTOS
DROP TABLE IF EXISTS `pagamentos`;
CREATE TABLE `pagamentos` (
  `id_pagamento` int NOT NULL AUTO_INCREMENT,
  `id_usuario` int NOT NULL,
  `valor_pago` decimal(10,2) NOT NULL,
  `forma_pagamento` enum('PIX','CARTAO','BOLETO') NOT NULL,
  `data_pagamento` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pagamento`),
  KEY `id_usuario` (`id_usuario`),
  CONSTRAINT `pagamentos_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Tabela CARRINHO (criar POR ÚLTIMO)
DROP TABLE IF EXISTS `carrinho`;
CREATE TABLE `carrinho` (
  `id_item` int NOT NULL AUTO_INCREMENT,
  `id_usuario` int NOT NULL,
  `id_livro` int NOT NULL,
  `quantidade` int DEFAULT '1',
  PRIMARY KEY (`id_item`),
  KEY `id_usuario` (`id_usuario`),
  KEY `id_livro` (`id_livro`),
  CONSTRAINT `carrinho_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`),
  CONSTRAINT `carrinho_ibfk_2` FOREIGN KEY (`id_livro`) REFERENCES `livros` (`id_livro`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

select * from carrinho;

USE loja_ebook;

INSERT INTO categorias (nome) VALUES 
('Romance'), ('Fantasia'), ('Suspense'), ('Tecnologia');

INSERT INTO livros (titulo, autor, descricao, preco, imagem, id_categoria) VALUES 
('O Alquimista', 'Paulo Coelho', 'Clássico da literatura brasileira', 29.90, NULL, 1),
('Harry Potter', 'J.K. Rowling', 'Magia e aventura', 39.90, NULL, 2);
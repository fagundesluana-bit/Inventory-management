CREATE DATABASE IF NOT EXISTS inventory_management_completo
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE inventory_management_completo;

CREATE TABLE IF NOT EXISTS administradores (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS categorias (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(90) NOT NULL UNIQUE,
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS produtos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    categoria_id INT UNSIGNED NULL,
    nome VARCHAR(140) NOT NULL,
    sku VARCHAR(60) NOT NULL UNIQUE,
    descricao TEXT NULL,
    quantidade INT UNSIGNED NOT NULL DEFAULT 0,
    estoque_minimo INT UNSIGNED NOT NULL DEFAULT 0,
    preco_custo DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    preco_venda DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_produtos_categoria FOREIGN KEY (categoria_id)
      REFERENCES categorias(id) ON DELETE SET NULL,
    INDEX idx_produtos_nome (nome),
    INDEX idx_produtos_quantidade (quantidade)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS movimentacoes_estoque (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    produto_id INT UNSIGNED NOT NULL,
    administrador_id INT UNSIGNED NULL,
    tipo ENUM('entrada', 'saida') NOT NULL,
    quantidade INT UNSIGNED NOT NULL,
    saldo_anterior INT UNSIGNED NOT NULL,
    saldo_posterior INT UNSIGNED NOT NULL,
    observacao VARCHAR(255) NULL,
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_mov_produto FOREIGN KEY (produto_id)
      REFERENCES produtos(id) ON DELETE CASCADE,
    CONSTRAINT fk_mov_admin FOREIGN KEY (administrador_id)
      REFERENCES administradores(id) ON DELETE SET NULL,
    INDEX idx_mov_criado_em (criado_em),
    INDEX idx_mov_produto (produto_id)
) ENGINE=InnoDB;

INSERT IGNORE INTO categorias (nome) VALUES
('Eletrônicos'), ('Acessórios'), ('Informática'), ('Materiais'), ('Outros');

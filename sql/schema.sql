-- FindIt: estrutura do banco (executavel do zero no XAMPP).
-- Cria as tabelas usuarios, categorias e itens.

CREATE DATABASE IF NOT EXISTS `FindIt`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `FindIt`;

-- Remove na ordem de dependencia para permitir reexecucao do zero.
DROP TABLE IF EXISTS itens;
DROP TABLE IF EXISTS usuarios;
DROP TABLE IF EXISTS categorias;

CREATE TABLE usuarios (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nome VARCHAR(100) NOT NULL,
  prontuario CHAR(9) DEFAULT NULL,
  email VARCHAR(150) NOT NULL,
  senha_hash VARCHAR(255) NOT NULL,
  perfil ENUM('comum', 'admin') NOT NULL DEFAULT 'comum',
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  excluido_em DATETIME DEFAULT NULL,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  atualizado_em DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_usuarios_prontuario (prontuario),
  UNIQUE KEY uq_usuarios_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE categorias (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nome VARCHAR(50) NOT NULL,
  slug VARCHAR(50) NOT NULL,
  excluido_em DATETIME DEFAULT NULL,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_categorias_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE itens (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  categoria_id INT UNSIGNED NOT NULL,
  nome VARCHAR(120) NOT NULL,
  descricao TEXT NOT NULL,
  local_encontrado VARCHAR(120) NOT NULL,
  data_encontrado DATE NOT NULL,
  status ENUM('disponivel', 'devolvido') NOT NULL DEFAULT 'disponivel',
  foto VARCHAR(255) NOT NULL,
  excluido_em DATETIME DEFAULT NULL,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  atualizado_em DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_itens_categoria (categoria_id),
  KEY idx_itens_criado (criado_em),
  KEY idx_itens_excluido (excluido_em),
  CONSTRAINT fk_itens_categoria
    FOREIGN KEY (categoria_id) REFERENCES categorias (id)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

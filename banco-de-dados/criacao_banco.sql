CREATE DATABASE loja_livros;

USE loja_livros;


-- =========================================
-- TABELA USUARIO
-- =========================================

CREATE TABLE USUARIO (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nome_usuario VARCHAR(100) NOT NULL,
    email_usuario VARCHAR(150) NOT NULL UNIQUE,
    senha_usuario VARCHAR(255) NOT NULL
);


-- =========================================
-- TABELA LIVRO
-- =========================================

CREATE TABLE LIVRO (
    id_livro INT AUTO_INCREMENT PRIMARY KEY,
    titulo_livro VARCHAR(150) NOT NULL,
    autor_livro VARCHAR(100) NOT NULL,
    preco_livro DECIMAL(10,2) NOT NULL,
    estoque_livro INT NOT NULL DEFAULT 0
);


-- =========================================
-- TABELA PEDIDO
-- =========================================

CREATE TABLE PEDIDO (
    id_pedido INT AUTO_INCREMENT PRIMARY KEY,
    data_pedido DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status_pedido VARCHAR(30) NOT NULL DEFAULT 'Pendente',
    id_usuario INT NOT NULL,

    FOREIGN KEY (id_usuario)
        REFERENCES USUARIO(id_usuario)
);


-- =========================================
-- TABELA ITEM_PEDIDO
-- =========================================

CREATE TABLE ITEM_PEDIDO (
    id_item INT AUTO_INCREMENT PRIMARY KEY,
    quantidade_item INT NOT NULL,
    preco_unitario DECIMAL(10,2) NOT NULL,
    id_pedido INT NOT NULL,
    id_livro INT NOT NULL,

    FOREIGN KEY (id_pedido)
        REFERENCES PEDIDO(id_pedido),

    FOREIGN KEY (id_livro)
        REFERENCES LIVRO(id_livro)
);
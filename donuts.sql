-- Criação de banco de dados, definição de caracteres e regras de comparação e sequencia de caracteres
CREATE DATABASE redondell_bd CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- usar banco de dados criado
USE redondell_bd;

-- Criar tabela de usuários, com id que será adicionado automaticamete, nome, login unico que nao pode se repetir e senha do usuário
CREATE TABLE usuario (
	id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    login VARCHAR(50) NOT NULL UNIQUE,
    senha VARCHAR(32) NOT NULL
) ENGINE=InnoDB; -- mecanismo de armazenamento padrão

-- Tabela de donuts (produtos do restaurante)
CREATE TABLE donut (
    id_donut INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT,
    categoria VARCHAR(50),
    origem VARCHAR(50),
    ingredientes TEXT,
    porcao VARCHAR(50),
    calorias INT,
    quantidade_estoque INT NOT NULL DEFAULT 0,
    estoque_minimo INT NOT NULL DEFAULT 0
) ENGINE=InnoDB;

-- Tabela de movimentação de estoque
-- Registra todas as entradas e saídas de donuts
CREATE TABLE movimentacao (
    id_movimentacao INT AUTO_INCREMENT PRIMARY KEY,
    id_donut INT NOT NULL,
    id_usuario INT NOT NULL,
    data_movimentacao DATE NOT NULL,
    tipo_movimentacao ENUM('entrada', 'saida') NOT NULL,
    quantidade INT NOT NULL,
    observacao VARCHAR(200),
    FOREIGN KEY (id_donut) REFERENCES donut(id_donut),
    FOREIGN KEY (id_usuario) REFERENCES usuario(id_usuario)
) ENGINE=InnoDB;

-- Inserção de dados de exemplo (mínimo de 3 por tabela) 

-- Usuários
INSERT INTO usuario (nome, login, senha) VALUES
('Admin', 'Adm', 'Admin123'),
('Zacarias', 'Zac', 'Moto123'),
('Proxima', 'Kay', 'Gemea123');

-- Comidas
INSERT INTO donut (nome, descricao, categoria, origem, ingredientes, porcao, calorias, quantidade_estoque, estoque_minimo) VALUES
('Booberry', 'Donut de massa branca recheado com blueberry e enfeitado com fantasma de chocolate branco.', 'Especial', 'São Paulo', 'Blueberry e chocolate branco', 'Unidade', 450, 15, 5),
('Teia de açucar', 'Donut de massa branca decorado com uma camada de chocolate preto e chocolate branco imitando teias', 'Simples', 'Bahia', 'Chocolate e chocolate branco.', 'Unidade', 310, 30, 10),
('Beijo do demonio', 'Donut de massa de chocolate recheado com chocolate com pimenta e decorado com chocolate branco pintado de vermelho', 'Especial', 'São Paulo', 'Chocolate, pimenta, chocolate branco e corante vermelho', 'Serve 1 pessoa', 480, 10, 3),
('Visão macabra', 'Donut de massa branca, recheio de framboesa e cobertura de chocolate.', 'Especial', 'São Paulo', 'Chocolate, creme de framboesa, glacê', 'Serve 1 pessoa', 380, 10, 3);

-- Movimentações de exemplo
INSERT INTO movimentacao (id_donut, id_usuario, data_movimentacao, tipo_movimentacao, quantidade, observacao) VALUES
(1, 1, '2025-10-01', 'entrada', 5, 'Compra semanal'),
(2, 2, '2025-10-02', 'saida', 20, 'Venda para evento'),
(3, 1, '2025-10-03', 'entrada', 8, 'Recebimento do fornecedor');

<?php
// Interface de autenticação de usuários (Login): Conexão e inicialização do banco
// Primeira página que deve ser criada

// Função centralizada para conexão com o banco de dados Via PDO

function conectar() {
    $host = 'localhost';
    $dbname = 'redondell_bd'; // Nome do banco de dados criado, deve ser alterado conforme a criação
    $user = 'root'; // Usuário padrão
    $password = 'Senai@118'; // Senha do banco de dados desse computador
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4"; // DSN de conexão
    $options = [
        PDO::ATTR_ERRMODE =>
        PDO::ERRMODE_EXCEPTION, // Modo de erro para exceções
        PDO::ATTR_DEFAULT_FETCH_MODE =>
        PDO::FETCH_ASSOC, // Modo de busca padrão como array associativo
        PDO::ATTR_EMULATE_PREPARES => false, // Desabilitar emulação de prepared statements
    ];
    return new PDO($dsn, $user, $password, $options); // Retorna a conexão PDO
}
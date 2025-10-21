<?php
// Interface principal do sistema (principal.php): Script para encerrar a sessão do usuário
// Oitava página que deve ser criada
session_start();
require_once 'autenticacao.php'; 
logout(); // Chama a função para encerrar a sessão
<?php
/**
 * ARQUIVO DE CONFIGURAÇÃO E CONEXÃO
 * Objetivo: Centralizar as credenciais do banco de dados.
 * Por que fazer isso? Se a senha ou o servidor mudar, alteramos apenas aqui,
 * em vez de caçar as variáveis em múltiplos arquivos (Princípio DRY).
 */

$host = '127.0.0.1';
$db   = 'calculadora_db';
$user = 'root';
$pass = '';
$port = '3306';

try {
    // DSN (Data Source Name): String que mapeia o caminho para o banco
    $dsn = "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4";

    // Instancia o objeto PDO, a interface mais segura e moderna do PHP para bancos de dados
    $pdo = new PDO($dsn, $user, $pass);

    // Configura o PDO para lançar exceções rigorosas em caso de erro, facilitando o debug
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (\PDOException $e) {
    // Em caso de falha crítica, a aplicação é interrompida.
    // ATENÇÃO: Nunca exiba $e->getMessage() para o usuário final em um sistema real,
    // pois isso expõe vulnerabilidades estruturais do seu servidor.
    die("Falha crítica de infraestrutura: Não foi possível conectar ao banco de dados.");
}
?>

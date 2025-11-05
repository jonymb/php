<?php
// recebe POST do formulário, valida e insere no MySQL com PDO (prepared statements)

$host = getenv('DB_HOST') ?: '127.0.0.1';
$db   = getenv('DB_NAME') ?: 'userdb';
$user = getenv('DB_USER') ?: 'user';
$pass = getenv('DB_PASS') ?: 'userpassword';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');

// validações básicas
if ($name === '' || $email === '') {
    header('Location: index.php?error=' . urlencode('Nome e e-mail são obrigatórios.'));
    exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: index.php?error=' . urlencode('E-mail inválido.'));
    exit;
}

try {
    $pdo = new PDO($dsn, $user, $pass, $options);

    // usar prepared statement para evitar injeção
    $stmt = $pdo->prepare('INSERT INTO users (name, email) VALUES (:name, :email)');
    $stmt->execute([':name' => $name, ':email' => $email]);

    header('Location: index.php?success=1');
    exit;
} catch (PDOException $e) {
    // se email duplicado (unique), retornar mensagem amigável
    if ($e->getCode() == '23000') {
        header('Location: index.php?error=' . urlencode('E-mail já cadastrado.'));
    } else {
        // para desenvolvimento podemos enviar mensagem; em produção logue e mostre genérica
        header('Location: index.php?error=' . urlencode('Erro ao salvar: ' . $e->getMessage()));
    }
    exit;
}

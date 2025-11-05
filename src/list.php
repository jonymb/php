<?php
// mostra todos os usuários cadastrados (leitura)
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

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    $stmt = $pdo->query('SELECT id, name, email, created_at FROM users ORDER BY created_at DESC');
    $users = $stmt->fetchAll();
} catch (PDOException $e) {
    $users = [];
    $error = $e->getMessage();
}
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Usuários</title>
  <link rel="stylesheet" href="src/styles.css">
</head>
<body>
  <div class="container">
    <h1>Usuários cadastrados</h1>

    <?php if (!empty($error)): ?>
      <div class="notice error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if (count($users) === 0): ?>
      <p class="small">Nenhum usuário encontrado.</p>
    <?php else: ?>
      <table class="table">
        <thead>
          <tr><th>Nome</th><th>E-mail</th><th>Cadastrado em</th></tr>
        </thead>
        <tbody>
          <?php foreach ($users as $u): ?>
            <tr>
              <td><?= htmlspecialchars($u['name']) ?></td>
              <td><?= htmlspecialchars($u['email']) ?></td>
              <td class="small"><?= htmlspecialchars($u['created_at']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>

    <div style="margin-top:12px">
      <a href="index.php" class="small">Voltar ao formulário</a>
    </div>
  </div>
</body>
</html>
<style>
    :root {
    --bg-color: #f5f7fb;
    --card-bg: #ffffff;
    --primary: #0069d9;
    --primary-dark: #0052a3;
    --border: #e0e4eb;
    --text: #1f2328;
    --text-light: #606770;
    --success: #e6ffed;
    --success-border: #b9f2c7;
    --error: #ffe6e6;
    --error-border: #f2b9b9;
    --shadow: 0 4px 12px rgba(0,0,0,0.08);
    --radius: 12px;
  }
  
  body {
    font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
    background: var(--bg-color);
    color: var(--text);
    padding: 0;
    margin: 0;
  }
  
  .container {
    max-width: 640px;
    margin: 50px auto;
    background: var(--card-bg);
    padding: 30px;
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    transition: transform 0.2s ease;
  }
  
  .container:hover {
    transform: translateY(-2px);
  }
  
  h1 {
    margin-top: 0;
    color: var(--primary-dark);
    font-weight: 600;
    text-align: center;
  }
  
  label {
    display: block;
    font-weight: 500;
    margin-top: 15px;
    margin-bottom: 5px;
  }
  
  input[type="text"],
  input[type="email"] {
    width: 100%;
    padding: 12px;
    border: 1px solid var(--border);
    border-radius: var(--radius);
    font-size: 15px;
    outline: none;
    transition: border-color 0.2s, box-shadow 0.2s;
  }
  
  input[type="text"]:focus,
  input[type="email"]:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 2px rgba(0,105,217,0.15);
  }
  
  button {
    margin-top: 20px;
    width: 100%;
    background: var(--primary);
    color: white;
    border: none;
    padding: 12px;
    border-radius: var(--radius);
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s, transform 0.1s;
  }
  
  button:hover {
    background: var(--primary-dark);
  }
  
  button:active {
    transform: scale(0.98);
  }
  
  .notice {
    padding: 12px 14px;
    border-radius: var(--radius);
    margin-bottom: 20px;
    font-size: 15px;
    line-height: 1.4;
  }
  
  .notice.success {
    background: var(--success);
    border: 1px solid var(--success-border);
    color: #207540;
  }
  
  .notice.error {
    background: var(--error);
    border: 1px solid var(--error-border);
    color: #8c2a2a;
  }
  
  .table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
  }
  
  .table th, .table td {
    padding: 10px;
    border-bottom: 1px solid var(--border);
    text-align: left;
  }
  
  .table th {
    background: #f1f4f8;
    color: var(--text-light);
    font-weight: 600;
  }
  
  .table tr:hover {
    background: #f9fbff;
  }
  
  .small {
    font-size: 0.9em;
    color: var(--text-light);
  }
  
  .links {
    display: flex;
    justify-content: center;
    gap: 12px;
    margin-top: 20px;
    flex-wrap: wrap;
  }
  
  a {
    color: var(--primary);
    text-decoration: none;
    font-weight: 500;
  }
  
  a:hover {
    text-decoration: underline;
  }
  
  @media (max-width: 480px) {
    .container {
      margin: 20px;
      padding: 20px;
    }
  
    h1 {
      font-size: 1.5rem;
    }
  
    button {
      font-size: 15px;
    }
  }
  
</style>
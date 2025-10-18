<?php
require __DIR__ . "/../../data/connect.php";
session_start();

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

$stmt = $pdo->prepare('SELECT * FROM usuario WHERE email = :email');
$stmt->bindParam(":email", $email);
$stmt->execute();
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$usuario) {
    echo "Usuário não encontrado!";
    var_dump($email);
    exit;
}

if (!password_verify($password, $usuario['senha'])) {
    echo "Senha incorreta!";
    var_dump($password, $usuario['senha']);
    exit;
}

$_SESSION['usuario_id'] = $usuario['client_id'];
$_SESSION['user_name']  = $usuario['nome'];

header('Location: /public/html/loading.html');
exit;

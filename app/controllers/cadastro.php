<?php 
require __DIR__ . "/../../data/connect.php";

ini_set("display_errors", 1);
ini_set("display_startup_errors", 1);
error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname     = $_POST['fullname'] ?? '';
    $reg_email    = $_POST['reg_email'] ?? '';
    $reg_password = $_POST['reg_password'] ?? '';

    // Criptografa a senha antes de salvar
    $hashedPassword = password_hash($reg_password, PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare('INSERT INTO usuario (nome, email, senha) VALUES (:nome, :email, :senha)');
        $stmt->bindParam(':nome', $fullname);
        $stmt->bindParam(':email', $reg_email);
        $stmt->bindParam(':senha', $hashedPassword);

        $stmt->execute();

        echo 'Usuário cadastrado com sucesso!';
        header('Location: /public/html/sucessfull.html');
        exit;
    } catch (PDOException $e) {
        echo "Erro ao cadastrar: " . $e->getMessage();
    }
}
?>

<?php
include "config/conexao.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $usuario = trim($_POST["usuario"]);
    $senha = $_POST["senha"];
    $confirmar = $_POST["confirmar-senha"];

    if ($senha !== $confirmar) {
        die("As senhas não coincidem.");
    }

    // Criptografar senha
    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

    // Verificar se usuário já existe
    $check = $conn->prepare("SELECT id FROM usuarios WHERE usuario = ?");
    $check->bind_param("s", $usuario);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        die("Usuário já cadastrado.");
    }

    // Inserir usuário
    $sql = $conn->prepare("INSERT INTO usuarios (usuario, senha) VALUES (?, ?)");
    $sql->bind_param("ss", $usuario, $senhaHash);

    if ($sql->execute()) {
        header("Location: index.html");
        exit;
    } else {
        echo "Erro ao cadastrar.";
    }
}
?>

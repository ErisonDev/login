<?php
session_start();
include "config/conexao.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $usuario = $_POST["usuario"];
    $senha   = $_POST["senha"];

    $sql = $conn->prepare("SELECT id, senha FROM usuarios WHERE usuario = ?");
    $sql->bind_param("s", $usuario);
    $sql->execute();
    $result = $sql->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($senha, $user["senha"])) {
            $_SESSION["usuario"] = $usuario;
            header("Location: tarefa.html");
            exit;
        }
    }

    echo "Usuário ou senha inválidos.";
}
?>

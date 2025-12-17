<?php
session_start();
if (!isset($_SESSION["usuario"])) {
    header("Location: login.html");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style2.css">
</head>
<body>

<h2>Bem-vindo, <?php echo $_SESSION["usuario"]; ?></h2>
<button onclick="addTask()">+ Add Task</button>

<div id="task-list"></div>

<a href="logout.php">Sair</a>

<script src="script.js"></script>
</body>
</html>

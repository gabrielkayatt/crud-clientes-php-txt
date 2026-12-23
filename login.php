<?php 
    include_once 'config.php';
    $erro = '';

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $usuario = $_POST['usuario'];
        $senha = $_POST['senha'];
        if($usuario == 'admin' && $senha == '123'){
            $_SESSION['usuario'] = $usuario;
            header('Location: painel.php');
            exit;
        }else{
            $erro = 'Usuário ou senha inválidos!';
        }
    }
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h2>Login</h2>
    <form method="post">
        <label for="usuario">Usuário</label><br>
        <input type="text" name="usuario" id="usuario" autofocus><br>

        <label for="senha">Senha</label><br>
        <input type="password" name="senha" id="senha"><br>

        <button type="submit">Entrar</button><br>

        <p style="color: red">
            <?= $erro; ?>
        </p>
    </form>
</body>
</html>
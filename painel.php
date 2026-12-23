<?php 
    include_once 'config.php';
    verificaLogin();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel</title>
</head>
<body>
    <h2>Painel principal</h2>
    <p>
        Bem vindo(a) <?php echo $_SESSION['usuario']; ?>
    </p><hr>

    <a href="cliente_novo.php">Cadastrar cliente</a> 
    <a href="mostra_cliente.php">Mostrar clientes</a> 
    <a href="logout.php">Sair</a> 
</body>
</html>
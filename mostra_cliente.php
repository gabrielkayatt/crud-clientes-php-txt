<?php 
    include_once 'config.php';
    verificaLogin();
    $clientes = [];

    if(file_exists('dados/clientes.txt')){
        $clientes = file('dados/clientes.txt');
    }
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clientes cadastrados</title>
</head>
<body>
    <h2>Clientes cadastrados</h2>
    <a href="cliente_novo.php">Novo cliente</a><br>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>E-mail</th>
            <th>Fone</th>
            <th>Ações</th>
        </tr>

        <?php foreach($clientes as $linha):
        $dados = explode(';', trim($linha));
        ?>
        <tr>
            <td><?= $dados[0]; ?></td>
            <td><?= $dados[1]; ?></td>
            <td><?= $dados[2]; ?></td>
            <td><?= $dados[3]; ?></td>
            <td>
                <a href="cliente_editar.php?id=<?= $dados[0]; ?>">Editar</a> 
                <a href="cliente_excluir.php?id=<?= $dados[0]; ?>" 
                   onclick="return confirm('Deseja excluir?')">Excluir</a> 
            </td>
        </tr>
        <?php endforeach; ?>
    </table><br>
    <a href="painel.php">Voltar</a>
</body>
</html>
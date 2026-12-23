<?php 
    include_once 'config.php';
    verificaLogin();
    $mensagem = '';

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $linhas = file('dados/clientes.txt');
        $id = count($linhas) + 1;
        $nome = $_POST['nome'];
        $email = $_POST['email'];
        $fone = $_POST['fone'];

        $linha = 
            $id . ';' . 
            $nome . ';' . 
            $email . ';' . 
            $fone . PHP_EOL;

        file_put_contents(
            'dados/clientes.txt',
            $linha,
            FILE_APPEND
        );

        $mensagem = 'Cliente cadastado com sucesso!';
    }
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo cliente</title>
</head>
<body>
    <h2>Novo cliente</h2>
    <form method="post">
        <label for="nome">Nome</label><br>
        <input type="text" name="nome" id="nome" autofocus><br>

        <label for="email">E-mail</label><br>
        <input type="email" name="email" id="email"><br>

        <label for="fone">Fone</label><br>
        <input type="text" name="fone" id="fone"><br>

        <button type="submit">
            Salvar
        </button><br>

        <a href="painel.php">Voltar</a><br>

        <?= $mensagem; ?>
    </form>
</body>
</html>
<?php
    include_once 'config.php';
    verificaLogin();
    $id = $_GET['id'];
    $linhas = file('dados/clientes.txt');
    $novoConteudo = '';

    foreach($linhas as $linha){
        $dados = explode(';', trim($linha));
        if($dados[0] != $id){
            $novoConteudo .= $linha;
        }
    }

    file_put_contents(
        'dados/clientes.txt',
        $novoConteudo,
    );

    header('Location: mostra_cliente.php');
    exit;
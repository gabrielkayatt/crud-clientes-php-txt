<?php 
    session_start();
    date_default_timezone_set('America/Sao_Paulo');

    function verificaLogin(){
        if(!isset($_SESSION['usuario'])){
            header('Location: login.php');
        }
    }
<?php

switch(@$_REQUEST['acao']) {
    
    case 'cadastrar':
        
        $nome = $_POST['nome_cliente'];
        $email = $_POST['email_cliente'];
        $telefone = $_POST['telefone_cliente'];
        $cpf = $_POST['cpf_cliente'];
        $dt_nasc = $_POST['dt_nasc_cliente'];
        $endereco = $_POST['endereco_cliente'];
        
      
        $sql = "INSERT INTO cliente (nome_cliente, email_cliente, telefone_cliente, cpf_cliente, dt_nasc_cliente, endereco_cliente) 
                VALUES ('{$nome}', '{$email}', '{$telefone}', '{$cpf}','{$dt_nasc}', '{$endereco}')";
        
        $res = $conn->query($sql);

        if($res == true) {
            print "<script>alert('Cliente cadastrado com sucesso!');</script>";
            print "<script>location.href='?page=listar-cliente';</script>";
        } else {
            print "<script>alert('Não foi possível cadastrar o cliente. Erro: " . $conn->error . "');</script>";
            print "<script>location.href='?page=listar-cliente';</script>";
        }
        break;

    case 'editar':
        
        $nome = $_POST['nome_cliente'];
        $email = $_POST['email_cliente'];
        $telefone = $_POST['telefone_cliente'];
        $cpf = $_POST['cpf_cliente'];
        $dt_nasc = $_POST['dt_nasc_cliente'];
        $endereco = $_POST['endereco_cliente'];
        
       
        $sql = "UPDATE cliente SET 
                    nome_cliente = '{$nome}', 
                    email_cliente = '{$email}', 
                    telefone_cliente = '{$telefone}', 
                    cpf_cliente = '{$cpf}', 
                    dt_nasc_cliente = '{$dt_nasc}', 
                    endereco_cliente = '{$endereco}' 
                WHERE id_cliente = ".$_REQUEST['id_cliente'];

        $res = $conn->query($sql);

        if($res == true){
            print "<script>alert('Cliente editado com sucesso!');</script>";
            print "<script>location.href='?page=listar-cliente';</script>";
        } else {
            print "<script>alert('Não foi possível editar o cliente. Erro: " . $conn->error . "');</script>";
            print "<script>location.href='?page=listar-cliente';</script>";
        }
        break;

    case 'excluir':
      
        $id_cliente = $_REQUEST['id_cliente'];

        
        $sql = "DELETE FROM cliente WHERE id_cliente = {$id_cliente}";

        $res = $conn->query($sql);

        if($res == true){
            print "<script>alert('Cliente excluído com sucesso!');</script>";
            print "<script>location.href='?page=listar-cliente';</script>";
        } else {
            print "<script>alert('Não foi possível excluir o cliente. Erro: " . $conn->error . "');</script>";
            print "<script>location.href='?page=listar-cliente';</script>";
        }
        break;
}
?>
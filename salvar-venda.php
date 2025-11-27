<?php 


switch(@$_REQUEST['acao']) {
    
    case 'cadastrar':
        $data = $_POST['data_venda'];
        $valor = $_POST['valor_venda'];
       
        $modelo_id = $_POST['modelo_id_modelo']; 
        $cliente_id = $_POST['cliente_id_cliente'];
        $funcionario_id = $_POST['funcionario_id_funcionario'];

        
        $sql = "INSERT INTO venda (data_venda, valor_venda, modelo_id_modelo, cliente_id_cliente, funcionario_id_funcionario) 
                    VALUES ('{$data}', '{$valor}', '{$modelo_id}', '{$cliente_id}', '{$funcionario_id}')";
        
        $res = $conn->query($sql);

        if($res == true) {
            print "<script>alert('Venda efetuada com sucesso!');</script>";
            print "<script>location.href='?page=listar-venda';</script>";
        } else {
            print "<script>alert('Não foi possível cadastrar a venda. Erro: " . $conn->error . "');</script>";
            print "<script>location.href='?page=listar-venda';</script>";
        }
        break;

    case 'editar':
        $data = $_POST['data_venda'];
        $valor = $_POST['valor_venda'];
        $modelo_id = $_POST['modelo_id_modelo']; 
        $cliente_id = $_POST['cliente_id_cliente'];
        $funcionario_id = $_POST['funcionario_id_funcionario'];

        
        $sql = "UPDATE venda SET 
                    data_venda = '{$data}', 
                    valor_venda = '{$valor}', 
                    modelo_id_modelo = '{$modelo_id}',
                    cliente_id_cliente = '{$cliente_id}',
                    funcionario_id_funcionario = '{$funcionario_id}'
                WHERE id_venda = ".$_REQUEST['id_venda'];

        $res = $conn->query($sql);

        if($res == true){
            print "<script>alert('Editou com sucesso!');</script>";
            print "<script>location.href='?page=listar-venda';</script>";
        } else {
            print "<script>alert('Não foi possível editar a venda. Erro: " . $conn->error . "');</script>";
            print "<script>location.href='?page=listar-venda';</script>";
        }
        break;

    case 'excluir':
      
        $id_venda = $_REQUEST['id_venda'];

        
        $sql = "DELETE FROM venda WHERE id_venda = {$id_venda}";

        $res = $conn->query($sql);

        if($res == true){
            print "<script>alert('Venda excluída com sucesso!');</script>";
            print "<script>location.href='?page=listar-venda';</script>"; 
        } else {
            print "<script>alert('Não foi possível excluir a venda. Erro: " . $conn->error . "');</script>";
            print "<script>location.href='?page=listar-venda';</script>";
        }
        break;
}
?>
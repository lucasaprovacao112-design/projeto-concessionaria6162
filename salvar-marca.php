<?php 

    switch(@$_REQUEST['acao']) {
        case 'cadastrar':
            $nome = $_POST['nome_marca'];
        
           
            $sql = "INSERT INTO marca (nome_marca) VALUES ('{$nome}')";
            $res = $conn->query($sql);

            if($res == true) {
                print "<script>alert('marca cadastrada com sucesso');</script>";
                print "<script>location.href='?page=listar-marca';</script>";
            }else{
                print "<script>alert('Nao foi possivel cadastrar o marca');</script>";
                print "<script>location.href='?page=listar-marca';</script>";
            }
            break;

    case 'editar':
            $nome = $_POST['nome_marca'];
    
            
            $sql = "UPDATE marca SET nome_marca= '{$nome}' WHERE id_marca=".$_REQUEST['id_marca'];

        $res = $conn->query($sql);

        if($res == true){
        print "<script>alert('Editou com sucesso!');</script>";
        print "<script>location.href='?page=listar-marca';</script>";
    }else{
        print "<script>alert('Não editar');</script>";
        print "<script>location.href='?page=listar-marca';</script>";
    }
    break;

    case 'excluir':
      
        $id_marca = $_REQUEST['id_marca'];
    
        $sql_modelos = "DELETE FROM modelo WHERE marca_id_marca = {$id_marca}";
        $conn->query($sql_modelos); 

      
        $sql = "DELETE FROM marca WHERE id_marca = {$id_marca}";
        
      

        $res = $conn->query($sql);

        if($res == true){
            print "<script>alert('marca excluído com sucesso!');</script>";
            print "<script>location.href='?page=listar-marca';</script>";
        } else {
     
            print "<script>alert('Não foi possível excluir a marca. Erro: " . $conn->error . "');</script>";
            print "<script>location.href='?page=listar-marca';</script>";
        }
        break;
}
?>
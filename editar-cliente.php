<h1>Editar cliente</h1>

<?php

$sql = "SELECT * FROM cliente WHERE id_cliente=".$_REQUEST['id_cliente'];

$res = $conn->query($sql);

$row = $res->fetch_object();
?>
<form action="?page=salvar-cliente" method="POST">
    <input type= "hidden" name="acao" value="editar">
    <input type= "hidden" name="id_cliente" value="<?php print $row-> id_cliente; ?>">

    
    <div class="mb-3">
        <label>nome
            <input type= "text" name="nome_cliente" class="form-control" value="<?php print $row-> nome_cliente; ?>">
</label>
</div>
<div class="mb-3">


    <label>Email
        <input type="email" name="email_cliente" class="form-control" value="<?php print $row->email_cliente; ?>">
    </label>
    </div>

</label>
</div>
<div class="mb-3">


<label>Telefone
     <input type="text" name="telefone_cliente" class="form-control" value="<?php print $row->telefone_cliente; ?>">
    </label>
    </div>
    <div>
 <div class="mb-3">


        <label>CPF
            <input type="number " name="cpf_cliente" class="form-control">
        </label>
    </div>
    


   <div class="mb-3">
        <label>Data de Nascimento
            <input type="date " name="dt_nasc_cliente" class="form-control">
        </label>
    </div>
   


   <div class="mb-3">
        <label>endereço
            <input type="text " name="endereço_cliente" class="form-control">
        </label>
    </div>
    


<div class="mb-3">
 
            <button type="submit" class="btn btn-primary">Enviar</button>
    </div>
</form>
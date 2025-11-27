<h1>Editar venda</h1>

<?php

$sql = "SELECT * FROM venda WHERE id_venda=".$_REQUEST['id_venda'];

$res = $conn->query($sql);

$row = $res->fetch_object();
?>
<form action="?page=salvar-venda" method="POST">
    <input type= "hidden" name="acao" value="editar">
    <input type= "hidden" name="id_venda" value="<?php print $row-> id_venda; ?>">
    <div class="mb-3">

        <label>nome
            <input type= "text" name="nome_venda" class="form-control" value="<?php print $row-> nome_venda; ?>">
</label>
</div>

        <button type="sumbit" class="btn btn-primary">Enviar</button>
</div>
</form>
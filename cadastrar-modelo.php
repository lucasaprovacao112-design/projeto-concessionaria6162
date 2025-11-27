<h1>Cadastrar modelo</h1>

<form action="?page=salvar-modelo" method="POST">
    <input type="hidden" name="acao" value="cadastrar">
    
    <div class="mb-3">
        <label for="marca_select" class="form-label">Marca</label>
        <select name="marca_id_marca" id="marca_select" class="form-control" required>
            <option value="">-= Escolha =-</option>
            <?php
              
              $sql = "SELECT id_marca, nome_marca FROM marca ORDER BY nome_marca ASC";
              $res = $conn->query($sql);
              $qtd = $res->num_rows;
              
              if($qtd > 0){
                while($row = $res->fetch_object()){
                   
                    print "<option value='{$row->id_marca}'>{$row->nome_marca}</option>";
                }
              } else {
             
                print "<option disabled>Não há marcas cadastradas</option>";
              }
            ?>
        </select>
        </div>

    <div class="mb-3">
        <label for="nome_modelo" class="form-label">Nome</label>
        <input type="text" name="nome_modelo" id="nome_modelo" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="cor_modelo" class="form-label">Cor</label>
        <input type="text" name="cor_modelo" id="cor_modelo" class="form-control" required> 
    </div>

    <div class="mb-3">
        <label for="ano_modelo" class="form-label">Ano</label>
        <input type="number" name="ano_modelo" id="ano_modelo" class="form-control" required min="1900" max="<?= date('Y') + 1 ?>"> 
    </div>

    <div class="mb-3">
        <label for="tipo_modelo" class="form-label">Tipo</label>
        <input type="text" name="tipo_modelo" id="tipo_modelo" class="form-control" required> 
    </div>

    
    <div class="mb-3">
        <button type="submit" class="btn btn-primary">Enviar</button>
    </div>
</form>
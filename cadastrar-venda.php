<h1>Cadastrar venda</h1>
<form action="?page=salvar-venda" method="POST">
    <input type="hidden" name="acao" value="cadastrar">
    
    <div class="mb-3">
        <label for="cliente_id_cliente">Cliente:</label>
        <select name="cliente_id_cliente" id="cliente_id_cliente" class="form-control" required>
            <option value="">Selecione o Cliente</option>
            <?php
           
            $sql_clientes = "SELECT id_cliente, nome_cliente FROM cliente ORDER BY nome_cliente";
            $res_clientes = $conn->query($sql_clientes);

            if ($res_clientes && $res_clientes->num_rows > 0) {
                while ($cliente = $res_clientes->fetch_object()) {
                    print "<option value='{$cliente->id_cliente}'>{$cliente->nome_cliente}</option>";
                }
            } else {
                print "<option value='' disabled>Nenhum cliente encontrado</option>";
            }
            ?>
        </select>
    </div>

    <div class="mb-3">
        <label for="funcionario_id_funcionario">Funcionário:</label>
        <select name="funcionario_id_funcionario" id="funcionario_id_funcionario" class="form-control" required>
            <option value="">Selecione o Funcionário</option>
            <?php
           
            $sql_funcionarios = "SELECT id_funcionario, nome_funcionario FROM funcionario ORDER BY nome_funcionario";
            $res_funcionarios = $conn->query($sql_funcionarios);

            if ($res_funcionarios && $res_funcionarios->num_rows > 0) {
                while ($funcionario = $res_funcionarios->fetch_object()) {
                    print "<option value='{$funcionario->id_funcionario}'>{$funcionario->nome_funcionario}</option>";
                }
            } else {
                print "<option value='' disabled>Nenhum funcionário encontrado</option>";
            }
            ?>
        </select>
    </div>

    <div class="mb-3">
        <label for="modelo_id_modelo">Modelo:</label>
        <select name="modelo_id_modelo" id="modelo_id_modelo" class="form-control" required>
            <option value="">Selecione o Modelo</option>

            <?php
      
            $sql_modelos = "SELECT id_modelo, nome_modelo FROM modelo ORDER BY nome_modelo"; 
            $res_modelos = $conn->query($sql_modelos);

            if ($res_modelos && $res_modelos->num_rows > 0) {
                while ($modelo = $res_modelos->fetch_object()) {
                    
                    print "<option value='{$modelo->id_modelo}'>{$modelo->nome_modelo}</option>";
                }
            } else {
                print "<option value='' disabled>Nenhum modelo encontrado</option>";
            }
            ?>
        </select>
    </div>
    
    <div class="mb-3">
        <label>Valor</label>
        <input type="number" name="valor_venda" class="form-control" step="0.01" required> 
    </div>
    
    <div class="mb-3">
        <label>Data</label>
        <input type="date" name="data_venda" class="form-control" value="<?php echo date('Y-m-d'); ?>" required> 
    </div>

    <div class="mb-3">
        <button type="submit" class="btn btn-primary">Enviar</button>
    </div>
</form>
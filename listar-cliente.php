
<h1>Listar cliente</h1>
<?php

$sql = "SELECT * FROM cliente";

$res = $conn-> query ($sql);

$qtd = $res->num_rows;

if( $qtd > 0) {
     print "<p>Encontrou <b>$qtd</b> resultado(s) </p>";
     print "<table class= 'table table-bordered table-striped table-hover'>";
     print "<tr>";
     print "<th>#</th>";
     print "<th>nome</th>";
     print "<th>Email</th>";
     print "<th>Telefone</th>";
     print "<th>Cpf</th>";
     print "<th>Data de nascimento</th>";
     print "<th>Endereço</th>";
     print "<th>Ações</th>";
     print "</tr>";
while ($row = $res -> fetch_object() ){
    print "<tr>";
    print "<td>".$row->id_cliente. "</td>";
    print "<td>".$row->nome_cliente. "</td>";
    print "<td>".$row->email_cliente. "</td>";
    print "<td>".$row->telefone_cliente. "</td>";
    print "<td>".$row->cpf_cliente. "</td>";

    print "<td>".$row->dt_nasc_cliente. "</td>"; 
    
    print "<td>".$row->endereco_cliente. "</td>";

    print "<td>
    <button class='btn btn-success' onclick=\"location.href='?page=editar-cliente&id_cliente={$row->id_cliente}'; \">Editar</button>
    <button class='btn btn-danger' onclick=\"if(confirm('tem certeza que deseja excluir?')){location.href='?page=salvar-cliente&acao=excluir&id_cliente={$row->id_cliente}';}else{false;}\">excluir</button>
      </td>";
      print "</tr>";
    
}
 print "</table>";
}else{
    print "<p>Não encontrou resultados</p>";
}

?>
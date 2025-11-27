<h1>Listar marca</h1>

<?php

$sql = "SELECT * FROM marca";

$res = $conn-> query ($sql);

$qtd = $res->num_rows;

if( $qtd > 0) {
      print "<p>Encontrou <b>$qtd</b> resultado(s) </p>";
       print "<table class= 'table table-bordered table-striped table-hover'>";
       print "<tr>";
       print "<th>#</th>";
       print "<th>nome</th>";
       print "<th>Ações</th>";
       print "</tr>";
while ($row = $res -> fetch_object() ){
    print "<tr>";
    print "<td>".$row->id_marca. "</td>";
    print "<td>".$row->nome_marca. "</td>";
   
    print "<td>
    <button class='btn btn-success' onclick=\"location.href='?page=editar-marca&id_marca={$row->id_marca}'; \">Editar</button>
    <button class='btn btn-danger' onclick=\"if(confirm('tem certeza que deseja excluir?')){location.href='?page=salvar-marca&acao=excluir&id_marca={$row->id_marca}';}else{false;}\">excluir</button>
     </td>";
     print "</tr>";
    

}
 print "</table>";
}else{
    print "<p>Não encontrou resultados</p>";
}

?>
<?php 
//arquivo para ser chamado sempre que precisar conectar ao banco de dados, por exemplos quando formos fazer um CRUD pelo php 

$host = "0.0.0.0";
$dbname = "data_base";
$user = "usuario";
$pass = "senha";

try {
    $conexao = new PDO(
        "pgsql:host=$host;dbname=$dbname",
        $user,
        $pass
    );
    return $conexao;
} catch(PDOException $e) {
    echo "Erro: ". $e->getMessage();
}
?>

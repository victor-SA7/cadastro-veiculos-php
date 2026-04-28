<?php
require_once 'conexão.php';

try{
$sql  = "SELECT * FROM veiculos";
$stmt = $pdo->prepare($sql);
$stmt->execute();

$veiculos = $stmt->fetchALL(PDO::FETCH_ASSOC);

echo json_encode($veiculos);

}
catch(PDOException $e){
    echo "Erro na consulta: " . $e->getMessage();
}
?>
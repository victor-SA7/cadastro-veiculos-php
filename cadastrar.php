<?php require_once 'conexão.php';
$placa = $_POST['placa'];
$marca = $_POST['marca'];
$modelo = $_POST['modelo'];
$ano_fabricacao = $_POST['ano_fabricacao'];
$ano_modelo = $_POST['ano_modelo'];
$cor = $_POST['cor'];
$combustivel = $_POST['combustivel'];
$quilometragem = $_POST['quilometragem'];
$chassi = $_POST['chassi'];
$renavam = $_POST['renavam'];
$observacoes = $_POST['observacoes']; 

try {
$sql = "INSERT INTO veiculos (placa, marca, modelo, ano_fabricacao, ano_modelo, cor, combustivel, quilometragem, chassi, renavam, observacoes)
        VaLUES (:placa, :marca, :modelo, :ano_fabricacao, :ano_modelo, :cor, :combustivel, :quilometragem, :chassi, :renavam, :observacoes)";

$stmt = $pdo->prepare($sql);
$stmt->bindParam(':placa', $placa);
$stmt->bindParam(':marca', $marca);
$stmt->bindParam(':modelo', $modelo);
$stmt->bindParam(':ano_fabricacao', $ano_fabricacao);
$stmt->bindParam(':ano_modelo', $ano_modelo);
$stmt->bindParam(':cor', $cor);
$stmt->bindParam(':combustivel', $combustivel);
$stmt->bindParam(':quilometragem', $quilometragem);
$stmt->bindParam(':chassi', $chassi);
$stmt->bindParam(':renavam', $renavam);
$stmt->bindParam(':observacoes', $observacoes);
if ($stmt->execute()) {
    echo "Veículo cadastrado com sucesso! <a href='index.php'>Voltar</a>";
}
} catch (PDOException $e) {
    die("Erro ao cadastrar veículo: " . $e->getMessage());
}
?>
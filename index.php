<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Veiculos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Cadastrar Novo Veiculo</h2>
    <form action="cadastrar.php" method="POST">
        <!-- Campos do formulário aqui -->
         <div>
            <label>Placa:</label>
            <input type="text" name="placa" required>
         </div>
            
         <div>
            <label>marca:</label>
            <input type="text" name="marca" required>
        </div>

         <div>
            <label>Modelo:</label>
            <input type="text" name="modelo" required>
        </div>

        <div>
            <label>Ano de fabricação:</label>
            <input type="number" name="ano_fabricacao" required>
         </div>

         <div>
            <label>Ano do Modelo</label>
            <input type="number" name="ano_modelo" required>
         </div>

         <div>
            <label>Cor:</label>
            <input type="text" name="cor" required>
         </div>

         <div>
            <label>Combustível:</label>
            <input type="text" name="combustivel" required>
         </div>
         
         <div>
            <label>Quilometragem:</label>
            <input type="number" step="0.01" name="quilometragem" required>
         </div>

         <div>
            <label>chassi:</label>
            <input type="text" name="chassi" required>
         </div>

         <div>
            <label>Renavam:</label>
            <input type="text" name="renavam" required>
         </div>

         <div>
            <label>Observacoes</label>
            <input type="text" name="observacoes" required>
         </div>

        <button type="submit">Gravar Veículo</button>
        <a href="consulta.html">ver lista de veiculos</a>

    </form>
</body>
</html>
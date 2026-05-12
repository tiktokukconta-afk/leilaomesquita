<?php
include('config.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recupere os valores enviados pelo formulário
    $nome = $_POST["Nome"];
    $cpf = $_POST["CPF"];
    $email = $_POST["email"];
    $ddd = $_POST["DDD"];
    $telefone = $_POST["Telefone"];
    $valorEntrada = $_POST["Valor_Entrada"];
    $mensagem = $_POST["Mensagem"];
    
    // Verifique se os campos obrigatórios não estão em branco
    if (empty($nome) || empty($cpf)) {
        // Exiba uma mensagem de erro
        echo "Por favor, preencha todos os campos obrigatórios.";
    } else {
        // Insira os dados na tabela financiamento
        $sql = "INSERT INTO financiamento (Nome, CPF, Email, DDD, Telefone, Valor_Entrada, Mensagem) VALUES ('$nome', '$cpf', '$email', '$ddd', '$telefone', '$valorEntrada', '$mensagem')";
        
        if ($conn->query($sql) === TRUE) {
            echo "Dados do financiamento foram enviados com sucesso!";
        } else {
            echo "Erro ao inserir os dados: " . $conn->error;
        }
    }
} else {
    header("Location: veiculo.php");
    exit();
}

$conn->close();
?>

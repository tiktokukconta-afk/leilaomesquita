<?php
include('config.php'); // Certifique-se de incluir o arquivo de configuração do banco de dados

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recupere os valores enviados pelo formulário
    $nome = $_POST["Nome"];
    $sobrenome = $_POST["Sobrenome"];
    $email = $_POST["Email"];
    $senha = $_POST["Senha"];
    $cpf = $_POST["CPF"];
    $dataNascimento = $_POST["DataNascimento"];
    $estado = $_POST["Estado"];
    $cidade = $_POST["Cidade"];
    $telefone = $_POST["Telefone"];
    
    // Verifique se os campos obrigatórios não estão em branco
    if (empty($nome) || empty($sobrenome) || empty($email) || empty($senha) || empty($cpf) || empty($dataNascimento) || empty($estado) || empty($cidade) || empty($telefone)) {
        // Exiba uma mensagem de erro
        echo "Por favor, preencha todos os campos obrigatórios.";
    } else {
        // Hash da senha (Você deve usar uma técnica de hash segura em produção)
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
        
        // Insira os dados na tabela de clientes
        $sql = "INSERT INTO clientes (Nome, Sobrenome, Email, Senha, CPF, DataNascimento, Estado, Cidade, Telefone) VALUES ('$nome', '$sobrenome', '$email', '$senhaHash', '$cpf', '$dataNascimento', '$estado', '$cidade', '$telefone')";
        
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
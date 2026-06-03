<?php
// src/api.php
header("Content-Type: application/json");

$host = 'mariadb';
$user = 'myuser';
$pass = 'mypass';
$db   = 'mydb';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Erro de conexão: " . $conn->connect_error]);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

// LISTAR CLIENTES
if ($method === 'GET') {
    $result = $conn->query("SELECT * FROM clientes ORDER BY id DESC");
    $clientes = [];
    while ($row = $result->fetch_assoc()) {
        $clientes[] = $row;
    }
    echo json_encode($clientes);
}

// ADICIONAR CLIENTE
if ($method === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    
    if (empty($data['nome']) || empty($data['email']) || empty($data['telefone'])) {
        echo json_encode(["status" => "error", "message" => "Preencha todos os campos."]);
        exit;
    }

    $nome = $conn->real_escape_string($data['nome']);
    $email = $conn->real_escape_string($data['email']);
    $telefone = $conn->real_escape_string($data['telefone']);

    $sql = "INSERT INTO clientes (nome, email, telefone) VALUES ('$nome', '$email', '$telefone')";
    
    if ($conn->query($sql)) {
        echo json_encode(["status" => "success", "message" => "Cliente adicionado!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Erro ao salvar: " . $conn->error]);
    }
}

// DELETAR CLIENTE
if ($method === 'DELETE') {
    $data = json_decode(file_get_contents("php://input"), true);
    $id = intval($data['id']);

    if ($id > 0) {
        $sql = "DELETE FROM clientes WHERE id = $id";
        if ($conn->query($sql)) {
            echo json_encode(["status" => "success", "message" => "Cliente removido!"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Erro ao deletar."]);
        }
    }
}

$conn->close();
?>

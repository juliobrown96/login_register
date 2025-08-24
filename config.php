<?php 

$host = '127.0.0.1';
$user = 'root';
$password = '';
$database = 'users_db';

$conn = new mysqli($host, $user, $password, $database);


if ($conn->connect_error) {
    die("Connection failed: ". $conn->connect_error );
}

// Testa conexão
if ($conn->connect_error) {
    die("❌ Falha na conexão: " . $conn->connect_error);
} else {
    echo "✅ Conexão bem-sucedida com o banco!";
}

?>
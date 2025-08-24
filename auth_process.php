<?php
// 1️⃣ Configurações de debug
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 2️⃣ Inicia sessão
session_start();

// 3️⃣ Inclui conexão
require_once 'config.php';

// 4️⃣ Função auxiliar para debug sem quebrar session
function debug($var) {
    echo '<pre>';
    print_r($var);
    echo '</pre>';
}

// 5️⃣ Registro
if (isset($_POST['register_btn'])) {
    // Recebe dados do formulário
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password_raw = $_POST['password'] ?? '';

    // Debug: ver se os dados chegaram
    debug($_POST);

    // Verifica se os campos não estão vazios
    if (empty($name) || empty($email) || empty($password_raw)) {
        $_SESSION['alerts'][] = [
            'type' => 'error',
            'message' => 'Todos os campos são obrigatórios!'
        ];
        $_SESSION['active_form'] = 'register';
        header('Location: index.php');
        exit();
    }

    // Hash da senha
    $password = password_hash($password_raw, PASSWORD_DEFAULT);

    // 5.1️⃣ Verifica se email já existe (prepared statement)
    $stmt = $conn->prepare("SELECT email FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $check_email = $stmt->get_result();

    if ($check_email->num_rows > 0) {
        $_SESSION['alerts'][] = [
            'type' => 'error',
            'message' => 'Email já registrado!'
        ];
        $_SESSION['active_form'] = 'register';
    } else {
        // 5.2️⃣ Inserir usuário
        $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $password);

        if ($stmt->execute()) {
            $_SESSION['alerts'][] = [
                'type' => 'success',
                'message' => 'Registrado com sucesso!'
            ];
            $_SESSION['active_form'] = 'login';
        } else {
            $_SESSION['alerts'][] = [
                'type' => 'error',
                'message' => 'Erro ao registrar: ' . $stmt->error
            ];
            $_SESSION['active_form'] = 'register';
        }
    }

    header('Location: index.php');
    exit();
}

// 6️⃣ Login
if (isset($_POST['login_btn'])) {
    $email = $_POST['email'] ?? '';
    $password_raw = $_POST['password'] ?? '';

    // Debug: ver se os dados chegaram
    debug($_POST);

    if (empty($email) || empty($password_raw)) {
        $_SESSION['alerts'][] = [
            'type' => 'error',
            'message' => 'Todos os campos são obrigatórios!'
        ];
        $_SESSION['active_form'] = 'login';
        header('Location: index.php');
        exit();
    }

    // Busca usuário
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->num_rows > 0 ? $result->fetch_assoc() : null;

    // Verifica senha
    if ($user && password_verify($password_raw, $user['password'])) {
        $_SESSION['name'] = $user['name'];
        $_SESSION['alerts'][] = [
            'type' => 'success',
            'message' => 'Login realizado com sucesso!'
        ];
    } else {
        $_SESSION['alerts'][] = [
            'type' => 'error',
            'message' => 'Email ou senha incorretos!'
        ];
        $_SESSION['active_form'] = 'login';
    }

    header('Location: index.php');
    exit();
}
?>

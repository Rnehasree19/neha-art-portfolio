<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/includes/db.php';

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$purpose = trim($_POST['purpose'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $purpose === '' || $message === '') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Please complete all fields with a valid email address.']);
    exit;
}

try {
    $stmt = $pdo->prepare('INSERT INTO collaboration_messages (name, email, purpose, message) VALUES (:name, :email, :purpose, :message)');
    $stmt->execute(['name' => $name, 'email' => $email, 'purpose' => $purpose, 'message' => $message]);
    echo json_encode(['success' => true, 'message' => 'Thank you! Your message has been received. I will get back to you soon.']);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'The message could not be saved right now. Please email rnehasree@gmail.com directly.']);
}
?>
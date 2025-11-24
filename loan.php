<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $book_id = $_POST['book_id'];
    $user_id = $_SESSION['user_id'];

    // Verificar si disponible
    $sql = "SELECT status FROM books WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $book_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $book = $result->fetch_assoc();

    if ($book['status'] == 'available') {
        // Registrar préstamo
        $loan_sql = "INSERT INTO loans (book_id, user_id) VALUES (?, ?)";
        $loan_stmt = $conn->prepare($loan_sql);
        $loan_stmt->bind_param("ii", $book_id, $user_id);
        $loan_stmt->execute();

        // Actualizar estado
        $update_sql = "UPDATE books SET status = 'occupied' WHERE id = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("i", $book_id);
        $update_stmt->execute();

        header("Location: index.php");
    } else {
        echo "Libro no disponible";
    }
}
?>
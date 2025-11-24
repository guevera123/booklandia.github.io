<?php
session_start();
include 'config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit;
}

// CRUD Libros (ejemplo simplificado; agrega forms para create/update/delete)
$sql = "SELECT b.*, c.name as category FROM books b LEFT JOIN categories c ON b.category_id = c.id";
$result = $conn->query($sql);

// Para create: Agrega un form similar para POST
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action'])) {
    if ($_POST['action'] == 'create_book') {
        // Maneja upload de imagen si es necesario (usa move_uploaded_file)
        $title = $_POST['title'];
        $author = $_POST['author'];
        // ... otros campos
        $sql = "INSERT INTO books (title, author, ...) VALUES (?, ?)";
        // Ejecuta
    }
    // Similar para update/delete
}

// Categorías CRUD similar

?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
</head>
<body>
    <h1>Administrar Libros</h1>
    <!-- Form para crear libro -->
    <form method="post">
        <input type="hidden" name="action" value="create_book">
        Title: <input type="text" name="title"><br>
        Author: <input type="text" name="author"><br>
        <!-- Otros campos: description, image (file), category_id (select) -->
        <button type="submit">Crear</button>
    </form>

    <table>
        <tr><th>ID</th><th>Title</th><th>Author</th><th>Category</th><th>Actions</th></tr>
        <?php while ($book = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $book['id']; ?></td>
                <td><?php echo $book['title']; ?></td>
                <td><?php echo $book['author']; ?></td>
                <td><?php echo $book['category']; ?></td>
                <td>
                    <a href="edit_book.php?id=<?php echo $book['id']; ?>">Edit</a>
                    <a href="delete_book.php?id=<?php echo $book['id']; ?>">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>

    <!-- Similar sección para categorías -->
</body>
</html>
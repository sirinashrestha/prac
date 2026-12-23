
<?php
require 'connect.php';

$id = $_GET['id'] ?? null;

$sql = "SELECT * FROM books WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$books = $stmt->fetch();

if (!$books) {
    exit("Book not found");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST["title"]);
    $author = trim($_POST["author"]);
    $price = trim($_POST["price"]);
    $category = trim($_POST["category"] ?? "");

    $sql = "UPDATE books
            SET title=?, author=?, price=?, category=?
            WHERE id=?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$title, $author, $price, $category, $id]);

    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Update Book</title>
</head>
<body>

    <h1>Update Books</h1>

    <form method="POST">

        <label>ID:</label><br>
        <input type="number" value="<?= htmlspecialchars($books['id']) ?>" disabled><br>

        <label>Title:</label><br>
        <input type="text" name="title"
        value="<?= htmlspecialchars($books['title']) ?>"><br>

        <label>Author:</label><br>
        <input type="text" name="author"
        value="<?= htmlspecialchars($books['author']) ?>"><br>

        <label>Price:</label><br>
        <input type="number" name="price"
        value="<?= htmlspecialchars($books['price']) ?>"><br>

        <label>Category:</label><br>
        <input type="text" name="category"
        value="<?= htmlspecialchars($books['category']) ?>"><br>

        <button type="submit">Update</button>

    </form>

    <a href="index.php">Back to books</a>

</body>
</html>

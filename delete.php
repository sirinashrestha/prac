<?php
require 'connect.php';

$id = $_GET['id'] ?? null;


if (isset($_POST['submit'])){

  $id = trim($_POST["id"]);

  $sql = "DELETE FROM books WHERE id=?";

  $stmt = $pdo->prepare($sql);

  $stmt->execute([$id]);

  header('Location:index.php');
  exit;

}

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Delete</title>
</head>
<body>
	<h1>Delete Books</h1>

	<form method="POST">

		<input type="hidden" name="id" value="<?=htmlspecialchars("$id")?>">

		<p>Are you sure you want to delete?</p>

		<button type="submit" name="submit">Delete</button>
		
	</form>

	<p><a href="index.php">Cancle</a></p>

</body>
</html>
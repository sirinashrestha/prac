<?php
require 'connect.php';

$stmt = $pdo -> query("SELECT * FROM books");
$books = $stmt -> fetchall();
?>


<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Books Management</title>
</head>
<body>
	<h1>Book List</h1>

	<table border="1" cellpadding="10">
		
		<tr>
			<th>ID</th>
			<th>Title</th>
			<th>Author</th>
			<th>Price</th>
			<th>Category</th>
			<th>Add</th>
			<th>Action</th>
			<td>Delete</td>
		</tr>


		<?php foreach ($books as $book): ?>

		<tr>
			<td> <?=htmlspecialchars($book['id']) ?> </td>
			<td> <?=htmlspecialchars($book['title']) ?> </td>
			<td> <?=htmlspecialchars($book['author']) ?> </td>
			<td> <?=htmlspecialchars($book['price']) ?> </td>
			<td> <?=htmlspecialchars($book['category']) ?> </td>
			<td> <a href="add.php?id=<?= $book['id'] ?>">Add</a> </td>
			<td> <a href="edit.php?id=<?= $book['id'] ?>">Edit</a> </td>
			<td> <a href="delete.php?id=<?= $book['id']  ?>">Delete</a></td>
		</tr>

		

		<?php endforeach; ?>
		


	</table>


</body>
</html>
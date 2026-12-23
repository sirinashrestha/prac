<?php
require 'connect.php';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $id = trim($_POST["id"]);
  $title = trim($_POST["title"]);
  $author = trim($_POST["author"]);
  $price = trim($_POST["price"]);
  $category = trim($_POST["category"] ?? "");

  if($title ===  '' || $author === ''){
  	$error = "Please enter book title and author"; 
  }else{
  		$sql = "INSERT INTO books (id, title, author, price, category) VALUES (?, ?, ?, ?, ?)";
  		$stmt = $pdo->prepare($sql);
  		
  		$stmt->execute([$id,$title,$author,$price,$category]);

  		header("Location: index.php");
  		exit;
  	}

  }

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Add Books</title>
</head>
<body>
	<h1>Add Book</h1>
	<?php if ($error): ?>
		<p><?=htmlspecialchars($error) ?></p>
	<?php endif; ?>

	<form method="POST">
		<label for="id">ID:</label><br>
		<input type="number" name="id"><br>
		<label for="title">Title:</label><br>
		<input type="text" name="title"><br>
		<label for="author">Author:</label><br>
		<input type="text" name="author"><br>
		<label for="price">Price:</label><br>
		<input type="number" name="price"><br>
		<label for="category">Category:</label><br>
		<input type="text" name="category"><br>

		<button type="submit">Add Book</button>
		
	</form>

	<p><a href="index.php">Back to books</a></p>



</body>
</html>
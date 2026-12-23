<?php
require 'connect.php';

if (isset($_POST['submit'])){

	if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = trim($_POST["name"]);
  $email = trim($_POST["email"]);
  $website = trim($_POST["website"]);
  $comment = trim($_POST["comment"]);
  $gender = trim($_POST["gender"] ?? "");


  $sql = "INSERT INTO MyGuests (firstname, lastname, email) VALUES (:firstname, :lastname, :email)";

  $stmt = $conn->prepare($sql);

  $stmt->execute($id);

  header('Location: index.php');
  exit;

}
}
?>
<<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>
	<form method="POST">
		
		<label for="fname">First name:</label><br>
  <input type="text" id="fname" name="fname"><br>
  <label for="lname">Last name:</label><br>
  <input type="text" id="lname" name="lname">
	</form>

	<p><a href="index.php">go to books</a></p>

</body>
</html>

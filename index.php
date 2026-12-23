<?php
require 'connect.php';
if($_SERVER['REQUEST_METHOD']==="POST"){
	$petname=$_POST['petname'];
$species=$_POST['species'];
$sql = "INSERT INTO exam_pets (petName,species)
		VALUES (:petname,:species)";
$stmt = $conn->prepare($sql);
$stmt->execute([
	":petname" => $petname,
	":species" => $species
]);
$sql = "SELECT * FROM exam_pets";
$stmt = $conn->prepare($sql);
$stmt->execute();
$petsdata = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html>
<head>
<title>EXAM</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h1>MOCK Exam</h1>

<?php foreach ($petsdata as $pd){ ?>

	<div  class = "card">
		<?php echo "Name: ".htmlspecialchars($pd['petName']) ?><br>
		<?php echo "Species: ".htmlspecialchars($pd['species']) ?><br>
	</div>

<?php } ?>
<form action="index.php" method="post">
Pet Name: <input type="text" name="petname" placeholder="Pet Name"><br>
<label for="species">Choose a species:</label>
<select id="species" name="species">
  <option value="dog">Dog</option>
  <option value="bird">Bird</option>
  <option value="cat">Cat</option>
  <option value="mouse">Mouse</option>
</select>
<input type="submit">
</form>

</body>
</html>
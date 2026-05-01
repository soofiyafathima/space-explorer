<?php include 'config.php';

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $type = $_POST['type'];
    $distance = $_POST['distance'];
    $desc = $_POST['description'];
    $img = $_POST['image'];

    $conn->query("INSERT INTO planets (name, type, distance, description, image)
    VALUES ('$name','$type','$distance','$desc','$img')");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Planet</title>
</head>

<body style="background:black; color:white; text-align:center;">

<h1>Add Planet 🚀</h1>

<form method="POST">
    <input name="name" placeholder="Planet Name"><br><br>
    <input name="type" placeholder="Type"><br><br>
    <input name="distance" placeholder="Distance"><br><br>
    <input name="image" placeholder="Image URL"><br><br>
    <textarea name="description" placeholder="Description"></textarea><br><br>
    <button name="submit">Add Planet</button>
</form>

</body>
</html>
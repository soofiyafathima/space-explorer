<?php include 'config.php';

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM planets WHERE id=$id");
$planet = $data->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<body style="background:black; color:white; text-align:center;">

<h1><?php echo $planet['name']; ?></h1>

<img src="<?php echo $planet['image']; ?>" width="300"><br><br>

<p>Type: <?php echo $planet['type']; ?></p>
<p>Distance: <?php echo $planet['distance']; ?></p>
<p><?php echo $planet['description']; ?></p>

<a href="index.php">⬅ Back</a>

</body>
</html>
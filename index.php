<?php include 'config.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Space Explorer</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>

<!-- 🌠 Shooting Stars -->
<div class="shooting-star" style="left:10%; animation-delay:0s;"></div>
<div class="shooting-star" style="left:40%; animation-delay:2s;"></div>
<div class="shooting-star" style="left:70%; animation-delay:4s;"></div>

<h1>🚀 Space Explorer</h1>

<a href="add_planet.php">➕ Add Planet</a>

<h2>🌍 Explore Planets</h2>

<div class="grid">

<?php
if(isset($_GET['search'])){
    $search = $_GET['search'];
    $result = $conn->query("SELECT * FROM planets WHERE name LIKE '%$search%'");
} else {
    $result = $conn->query("SELECT * FROM planets");
}

while($row = $result->fetch_assoc()){
?>

<div class="card">
    
    <h3><?php echo $row['name']; ?></h3>

    <img src="<?php echo $row['image']; ?>">

    <p>Type: <?php echo $row['type']; ?></p>

    <p>Distance: <?php echo $row['distance']; ?></p>

    <a href="planet.php?id=<?php echo $row['id']; ?>">
        🔍 Explore
    </a>

</div>

<?php } ?>

</div>

</body>
</html>
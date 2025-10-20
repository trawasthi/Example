<?php
session_start();
include 'db.php';

// Only allow logged-in users
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Check if ID is provided
if (!isset($_GET['id'])) {
    header("Location: home.php");
    exit();
}

$animalId = $_GET['id'];
$message = "";

// Fetch animal details
$stmt = $conn->prepare("SELECT * FROM animal WHERE animalid = :animalid");
$stmt->bindParam(':animalid', $animalId);
$stmt->execute();
$animal = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$animal) {
    die("Animal not found.");
}

// Handle deletion
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete'])) {
    try {
        $sql = "DELETE FROM animal WHERE animalid = :animalid";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':animalid', $animalId);
        $stmt->execute();
        $message = "✅ Animal deleted successfully!";
    } catch (PDOException $e) {
        $message = "❌ Error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Delete Animal</title>
</head>
<body>
    <h2>Delete Animal</h2>

    <?php if ($message): ?>
        <p style="color:green;"><?php echo $message; ?></p>
        <p><a href="home.php">Back to Home</a></p>
    <?php else: ?>
        <p>Are you sure you want to delete this animal?</p>
        <ul>
            <li><strong>Name:</strong> <?php echo htmlspecialchars($animal['name']); ?></li>
            <li><strong>Type:</strong> <?php echo htmlspecialchars($animal['animal_type']); ?></li>
            <li><strong>Adoption Fee:</strong> $<?php echo number_format($animal['adoption_fee'], 2); ?></li>
            <li><strong>Sex:</strong> <?php echo htmlspecialchars($animal['sex']); ?></li>
            <li><strong>Desexed:</strong> <?php echo $animal['desexed'] ? "Yes" : "No"; ?></li>
        </ul>

        <form method="post" action="">
            <button type="submit" name="delete">Delete</button>
            <button type="button" onclick="window.location.href='home.php'">Cancel</button>
        </form>
    <?php endif; ?>

    <p><a href="home.php">Back to Home</a> | <a href="logout.php">Logout</a></p>
</body>
</html>

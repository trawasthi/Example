<?php
session_start();
include 'db.php';

// Only allow logged-in users
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$message = "";

// Check if ID is provided
if (!isset($_GET['id'])) {
    header("Location: home.php");
    exit();
}

$animalId = $_GET['id'];

// Fetch animal details
$stmt = $conn->prepare("SELECT * FROM animal WHERE animalid = :animalid");
$stmt->bindParam(':animalid', $animalId);
$stmt->execute();
$animal = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$animal) {
    die("Animal not found.");
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $animalType = $_POST['animal_type'];
    $adoptionFee = $_POST['adoption_fee'];
    $sex = $_POST['sex'];
    $desexed = $_POST['desexed'];

    try {
        $sql = "UPDATE animal 
                SET name = :name, animal_type = :animal_type, adoption_fee = :adoption_fee, sex = :sex, desexed = :desexed 
                WHERE animalid = :animalid";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':animal_type', $animalType);
        $stmt->bindParam(':adoption_fee', $adoptionFee);
        $stmt->bindParam(':sex', $sex);
        $stmt->bindParam(':desexed', $desexed);
        $stmt->bindParam(':animalid', $animalId);
        $stmt->execute();

        $message = "✅ Animal updated successfully!";
        // Refresh animal data
        $stmt = $conn->prepare("SELECT * FROM animal WHERE animalid = :animalid");
        $stmt->bindParam(':animalid', $animalId);
        $stmt->execute();
        $animal = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $message = "❌ Error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Animal</title>
</head>
<body>
    <h2>Edit Animal</h2>

    <?php if ($message): ?>
        <p style="color:green;"><?php echo $message; ?></p>
    <?php endif; ?>

    <form method="post" action="">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" maxlength="100" value="<?php echo htmlspecialchars($animal['name']); ?>" required><br><br>

        <label for="animal_type">Type:</label>
        <select id="animal_type" name="animal_type" required>
            <option value="Dog" <?php if ($animal['animal_type']=="Dog") echo "selected"; ?>>Dog</option>
            <option value="Cat" <?php if ($animal['animal_type']=="Cat") echo "selected"; ?>>Cat</option>
            <option value="Bird" <?php if ($animal['animal_type']=="Bird") echo "selected"; ?>>Bird</option>
        </select><br><br>

        <label for="adoption_fee">Adoption Fee ($):</label>
        <input type="number" id="adoption_fee" name="adoption_fee" min="0" value="<?php echo $animal['adoption_fee']; ?>" required><br><br>

        <label for="sex">Sex:</label>
        <select id="sex" name="sex" required>
            <option value="Male" <?php if ($animal['sex']=="Male") echo "selected"; ?>>Male</option>
            <option value="Female" <?php if ($animal['sex']=="Female") echo "selected"; ?>>Female</option>
        </select><br><br>

        <label for="desexed">Desexed?</label>
        <select id="desexed" name="desexed" required>
            <option value="1" <?php if ($animal['desexed']==1) echo "selected"; ?>>Yes</option>
            <option value="0" <?php if ($animal['desexed']==0) echo "selected"; ?>>No</option>
        </select><br><br>

        <button type="submit">Update</button>
        <button type="button" onclick="window.location.href='home.php'">Cancel</button>
    </form>

    <p><a href="home.php">Back to Home</a> | <a href="logout.php">Logout</a></p>
</body>
</html>

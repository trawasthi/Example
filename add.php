<?php
session_start();
include 'db.php';

// Only allow logged-in users
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$message = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $animalType = $_POST['animal_type'];
    $adoptionFee = $_POST['adoption_fee'];
    $sex = $_POST['sex'];
    $desexed = $_POST['desexed'];

    try {
        $sql = "INSERT INTO animal (name, animal_type, adoption_fee, sex, desexed) 
                VALUES (:name, :animal_type, :adoption_fee, :sex, :desexed)";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':animal_type', $animalType);
        $stmt->bindParam(':adoption_fee', $adoptionFee);
        $stmt->bindParam(':sex', $sex);
        $stmt->bindParam(':desexed', $desexed);
        $stmt->execute();

        $message = "✅ New animal added successfully!";
    } catch (PDOException $e) {
        $message = "❌ Error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Animal</title>
</head>
<body>
    <h2>Add a New Animal</h2>

    <?php if ($message): ?>
        <p style="color:green;"><?php echo $message; ?></p>
    <?php endif; ?>

    <form method="post" action="add.php">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" maxlength="100" required><br><br>

        <label for="animal_type">Type:</label>
        <select id="animal_type" name="animal_type" required>
            <option value="Dog">Dog</option>
            <option value="Cat">Cat</option>
            <option value="Bird">Bird</option>
        </select><br><br>

        <label for="adoption_fee">Adoption Fee ($):</label>
        <input type="number" id="adoption_fee" name="adoption_fee" min="0" required><br><br>

        <label for="sex">Sex:</label>
        <select id="sex" name="sex" required>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
        </select><br><br>

        <label for="desexed">Desexed?</label>
        <select id="desexed" name="desexed" required>
            <option value="1">Yes</option>
            <option value="0">No</option>
        </select><br><br>

        <button type="submit">Add</button>
        <button type="button" onclick="window.location.href='home.php'">Cancel</button>
    </form>

    <p><a href="home.php">Back to Home</a> | <a href="logout.php">Logout</a></p>
</body>
</html>
